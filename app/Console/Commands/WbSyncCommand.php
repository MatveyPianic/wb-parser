<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DataSynchronizer;

class WbSyncCommand extends Command
{
    // Как команда будет вызываться в терминале
    protected $signature = 'wb:sync';
    protected $description = 'Запуск парсера данных маркетплейса';

    public function handle(DataSynchronizer $synchronizer)
    {
        // Снимаем лимит памяти для этого скрипта
        ini_set('memory_limit', '-1');

        // Поперла игруля
        $this->info('Старт сборщика данных...');

        // Единый диапазон дат для доходов, продаж и заказов, можно менять по своему усмотрению, сейчас весь 2026
        $params = [
            'dateFrom' => '2026-01-01',
            'dateTo' => '2026-12-31'
        ];

        // Качаем доходы
        $this->comment('Скачиваю incomes (поступления)...');
        $incomesCount = $synchronizer->sync('incomes', 'wb_incomes', $params);
        $this->info("Успешно! Сохранено доходов: {$incomesCount}");

        // Качаем продажи
        $this->comment('Скачиваю sales (продажи)...');
        $salesCount = $synchronizer->sync('sales', 'wb_sales', $params);
        $this->info("Успешно! Сохранено продаж: {$salesCount}");

        // Качаем заказы
        $this->comment('Скачиваю orders (заказы)...');
        $ordersCount = $synchronizer->sync('orders', 'wb_orders', $params);
        $this->info("Успешно! Сохранено заказов: {$ordersCount}");

        // Качаем склады (за текущий день)
        $this->comment('Скачиваю stocks (склады)...');
        $stocksCount = $synchronizer->sync('stocks', 'wb_stocks', ['dateFrom' => date('Y-m-d')]);
        $this->info("Успешно! Сохранено складов: {$stocksCount}");

        $this->info('Синхронизация полностью завершена успешно!');
    }
}