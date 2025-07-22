<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

/**
 * cronで毎分タスクで呼ばれるコマンドを登録する
 * すべてworkerで実行されるため、/home/ 配下等、実行ユーザーを指定する必要がある場合はcrontabに直接記述する
 */

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \App\Console\Commands\TotalByTimeCommand::class
        , \App\Console\Commands\TotalDailyCommand::class
        , \App\Console\Commands\DeleteCsvDownloadFiles::class
        , \App\Console\Commands\DeleteCsvUploadFiles::class
        , \App\Console\Commands\DeleteWarmupSetting::class
        , \App\Console\Commands\DeleteLogFiles::class
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('command:TotalByTimeCommand')->hourly(5);
        $schedule->command('command:TotalDailyCommand')->dailyAt('0'.config("const.RECOUNT_TIME").':15');
        $schedule->command('command:DeleteCsvDownloadFiles')->dailyAt('00:00');
        //$schedule->command('command:DeleteCsvUploadFiles')->dailyAt('00:25');
        $schedule->command('command:DeleteWarmupSetting')->dailyAt('00:00'); // 管理コードが存在しないウォームアップ設定を削除
        $schedule->command('command:DeleteLogFiles')->dailyAt('00:00'); // 7日より前のログファイルを削除
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
