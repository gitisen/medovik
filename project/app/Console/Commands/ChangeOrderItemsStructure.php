<?php

namespace App\Console\Commands;

use App\Http\Controllers\TestController;
use Illuminate\Console\Command;

class ChangeOrderItemsStructure extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'change:orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Orders changed ';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        (new TestController())->add_date_and_status_in_orders();
//        $this->output->write('successful');
    }
}
