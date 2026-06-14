<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class DataSynchronizer
{
    protected WbApiService $apiService;

    public function __construct(WbApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function sync(string $endpoint, string $table, array $dateParams): int
    {
        $page = 1;
        $totalSynced = 0;

        do {
            // Скачиваем страницу данных
            $response = $this->apiService->fetchPage($endpoint, $dateParams, $page);

            // Если нас заблокировали (может прийти пустой массив из-за ошибки 429) то останавливаемся
            if (empty($response) || !isset($response['data'])) {
                break;
            }

            $items = $response['data'];
            $meta = $response['meta'] ?? [];
            $lastPage = $meta['last_page'] ?? 1;

            if (empty($items)) {
                break;
            }

            $insertData = [];
            foreach ($items as $item) {
                $externalId = $item['sale_id'] ?? $item['g_number'] ?? $item['income_id'] ?? null;

                $insertData[] = [
                    'external_id' => $externalId,
                    'date' => isset($item['date']) ? date('Y-m-d', strtotime($item['date'])) : date('Y-m-d'),
                    'raw_data' => json_encode($item),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
            }

            DB::table($table)->insert($insertData);
            $totalSynced += count($items);
            
            // Выводим прогресс в консоль, чтобы видеть что скрипт живой
            dump("Эндпоинт {$endpoint}: обработана страница {$page} из {$lastPage}");

            $page++;

            // Прописал тайм аут, спим 1 секунду перед следующим запросом, чтобы сервер не ругался
            sleep(1); 

        } while ($page <= $lastPage);

        return $totalSynced;
    }
}