<?php

namespace App\Console\Commands;

use App\Repositorties\orderRepo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class releaseReservedStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:release-reserved-stock';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'realese reserved quantity';

    /**
     * Execute the console command.
     */
    private $order;
    public function __construct(orderRepo $order)
    {
        parent::__construct();
        $this->order = $order;
    }
    public function handle()
    {
        $this->order->orderExpire();
    }
}
