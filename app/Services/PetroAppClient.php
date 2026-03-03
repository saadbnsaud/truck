<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use RuntimeException;

class PetroAppClient
{
    protected string $baseUrl;
    protected int $timeout;
    protected string $username;
    protected string $password;
    protected string $cacheKey;

public function __construct()
{
    $this->baseUrl  = rtrim(config('petroapp.base_url'), '/');
    $this->username = (string) config('petroapp.username');
    $this->password = (string) config('petroapp.password');
    $this->timeout  = (int) config('petroapp.timeout', 15);

    // هذا مو هو التوكن نفسه، إنما "مفتاح الكاش" فقط
    $this->cacheKey = config('petroapp.api_key', 'petroapp.api_token');
}


    protected function client(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->timeout($this->timeout)
            ->acceptJson()
            ->retry(2, 500); // محاولتان إضافيتان عند الفشل المؤقت
    }

    /** اجلب/حدّث التوكن، مع كاش */
    public function token(bool $forceRefresh = false): string
    {
        if (!$forceRefresh) {
            if ($cached = Cache::get($this->cacheKey)) {
                return $cached;
            }
        }

        $resp = $this->client()->post('get_apiKey', [
            'username' => $this->username,
            'password' => $this->password,
        ]);

        $data = $this->ok($resp);
        $apiKey     = Arr::get($data, 'data.api_key');
        $expiresSec = (int) Arr::get($data, 'data.expires_in', config('petroapp.cache_ttl_fallback', 3600));

        if (!$apiKey) {
            throw new RuntimeException('API key missing in response.');
        }

        // نخزن أقل من مدة الانتهاء بقليل (هامش 60 ثانية)
        $ttl = max(60, $expiresSec - 60);
        Cache::put($this->cacheKey, $apiKey, now()->addSeconds($ttl)); // Cache::put يقبل DateTime/秒
        return $apiKey;
    }

    /** ريفرش للتوكن */
    public function refreshToken(): string
    {
        $resp = $this->client()
            ->withToken($this->token()) // لو انتهى سيجلب جديد من الكاش/السيرفر
            ->post('refresh_token');

        $data = $this->ok($resp);
        $apiKey     = Arr::get($data, 'data.api_key');
        $expiresSec = (int) Arr::get($data, 'data.expires_in', config('petroapp.cache_ttl_fallback', 3600));

        if (!$apiKey) {
            throw new RuntimeException('API key missing in refresh response.');
        }

        $ttl = max(60, $expiresSec - 60);
        Cache::put($this->cacheKey, $apiKey, now()->addSeconds($ttl));
        return $apiKey;
    }

    /** المركبات */
    public function vehicles(int $page = 1, ?string $plate = null): array
    {
        $query = ['page' => $page];
        if ($plate !== null && $plate !== '') {
            $query['plate'] = $plate;
        }

        $resp = $this->client()
            ->withToken($this->token())
            ->get('vehicles', $query);

        return $this->ok($resp);
    }

    /** إضافة رحلة */
    public function insertTrip(array $payload): array
    {
        // توقع الحقول: plate, trip_number, max_trip_consumption_rial, start_date, end_date
        $resp = $this->client()
            ->withToken($this->token())
            ->post('insert_trip', $payload);

        return $this->ok($resp);
    }

    /** زيادة استهلاك مركبة */
    public function increaseVehicleConsumption(string $plate, float $currentConsumptionSAR): array
    {
        $resp = $this->client()
            ->withToken($this->token())
            ->post('increase_vehicle_consumption', [
                'plate'               => $plate,
                'current_consumption' => $currentConsumptionSAR,
            ]);

        return $this->ok($resp);
    }

    /** تحديث رحلة */
    public function updateTrip(array $payload): array
    {
        $resp = $this->client()
            ->withToken($this->token())
            ->post('update_trip', $payload);

        return $this->ok($resp);
    }

    /** قائمة الرحلات المُحدّثة */
    public function updatedTrips(array $filters = []): array
    {
        // المدخلات المحتملة: date_from, date_to, status
        $resp = $this->client()
            ->withToken($this->token())
            ->get('updated_trips', $filters);

        return $this->ok($resp);
    }

    /** ربط مركبة برحلة */
    public function assignVehicleToTrip(string $tripNumber, string $plate): array
    {
        $resp = $this->client()
            ->withToken($this->token())
            ->post('assign_vehicle_to_trip', [
                'trip_number' => $tripNumber,
                'plate'       => $plate,
            ]);

        return $this->ok($resp);
    }

    /** إزالة مركبة من رحلة */
    public function removeVehicleFromTrip(string $tripNumber, string $plate): array
    {
        $resp = $this->client()
            ->withToken($this->token())
            ->post('remove_vehicle_from_trip', [
                'trip_number' => $tripNumber,
                'plate'       => $plate,
            ]);

        return $this->ok($resp);
    }

    /** تفعيل/إيقاف رحلة */
    public function activateTrip(string $tripNumber): array
    {
        $resp = $this->client()
            ->withToken($this->token())
            ->post("active_trip/{$tripNumber}");

        return $this->ok($resp);
    }

    public function deactivateTrip(string $tripNumber): array
    {
        $resp = $this->client()
            ->withToken($this->token())
            ->post("deactivate_trip/{$tripNumber}");

        return $this->ok($resp);
    }

    /** سجلات حالة الرحلات */
    public function tripStatusLogs(int $page = 1): array
    {
        $resp = $this->client()
            ->withToken($this->token())
            ->get('trip_status_logs', ['page' => $page]);

        return $this->ok($resp);
    }

    /** سجلات رحلات المركبات */
    public function vehiclesTripLogData(int $page = 1, ?string $tripNumber = null): array
    {
        $query = ['page' => $page];
        if ($tripNumber) $query['trip_number'] = $tripNumber;

        $resp = $this->client()
            ->withToken($this->token())
            ->get('vehicles_trip_log_data', $query);

        return $this->ok($resp);
    }

    /** فواتير الشركة */
    public function bills(array $query): array
    {
        // مثل: ['page'=>1,'from'=>'YYYY-mm-dd','to'=>'YYYY-mm-dd','branch_name'=>'...','lang'=>'ar']
        $resp = $this->client()
            ->withToken($this->token())
            ->get('bills', $query);

        return $this->ok($resp);
    }

    /** فواتير برقم رحلة */
    public function billsForTrip(int $page, string $tripNumber): array
    {
        $resp = $this->client()
            ->withToken($this->token())
            ->get('bills', ['page' => $page, 'trip_number' => $tripNumber]);

        return $this->ok($resp);
    }

    /** مواقع PetroApp (مع فلترة اختيارية) */
    public function petroappLocations(array $query): array
    {
        // أمثلة: ['page'=>1] أو ['page'=>1,'search_request'=>'24.55,46.62'] أو بالاسم
        $resp = $this->client()
            ->withToken($this->token())
            ->get('petroapp_locations', $query);

        return $this->ok($resp);
    }

    /** فحص الاستجابة وتوحيد الأخطاء */
    protected function ok(Response $resp): array
    {
        if ($resp->failed()) {
            throw new RuntimeException('HTTP error: '.$resp->status().' - '.$resp->body());
        }
        $json = $resp->json();

        // بعض نقاط النهاية تُرجع success=true حتى لو لا توجد بيانات - نمُررها كما هي
        if (!is_array($json)) {
            throw new RuntimeException('Invalid JSON response.');
        }
        return $json;
    }
}
