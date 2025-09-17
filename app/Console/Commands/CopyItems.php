<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;

class CopyItems extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:copy-items {itemsName}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    const MAX_ITEMS = 150_000;
    const ITEMS_PER_PAGE = 500;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $maxPages = self::MAX_ITEMS / self::ITEMS_PER_PAGE; // ограничитель на всякий случай

        for ($page = 1; $page < $maxPages; $page++) {
            $body = $this->getItemsPage($this->argument('itemsName'), $page);

            if (empty($body['data'])) {
                dd ('break on page:', $page);
                break;
            }

            DB::table($this->argument('itemsName'))->insert($body['data']);

            Sleep::for(1)->second();    // во избежание ошибки 429 Too Many Requests
        }
    }

    private function getItemsPage(string $itemsName, int $page): array
    {
        $dateFrom = match ($itemsName) {
            default => '1970-01-01',
            'stocks' => now()->toDateString(),
        };

        $response = Http::get(
            'http://' . config('elmikeev.wb_host') . ':' . config('elmikeev.wb_port') . "/api/$itemsName", 
            [
                'dateFrom' => $dateFrom,
                'dateTo' => now()->toDateString(),
                'page'  => $page,
                'limit' => self::ITEMS_PER_PAGE,
                'key' => config('elmikeev.wb_key'),
            ]
        );

        return $response->json();
    }
}
