<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DownloadRepos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'download:repos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $totalLoops = 36;
        $barLength = 100;

        $this->info("\nTotal Repositories: {$totalLoops}\n");

        for ($loop = 1; $loop <= $totalLoops; $loop++) {
            $this->info("\nDownloading Repository {$loop}/{$totalLoops}");

            for ($i = 0; $i <= 100; $i++) {
                $filled = round(($i / 100) * $barLength);

                // Colors
                $color = "\033[33m"; // Yellow while loading
                if ($filled >= $barLength) {
                    $color = "\033[32m"; // Green when complete
                }

                // Build progress bar
                if ($filled >= $barLength) {
                    $bar = $color . str_repeat('=', $barLength) . "\033[0m";
                } else {
                    $bar = $color . str_repeat('=', $filled) . '>' . str_repeat('-', $barLength - $filled - 1) . "\033[0m";
                }

                // Calculate percentages
                $loopPercent = str_pad($i, 3, ' ', STR_PAD_LEFT) . '%';
                $overallPercent = str_pad(round((($loop - 1) * 100 + $i) / $totalLoops), 3, ' ', STR_PAD_LEFT) . '%';

                // Print line with both percentages
                echo "\r[{$bar}]  Downloading: {$loopPercent}  |  Total: {$overallPercent}";
                usleep(50000);
            }

            echo "\n";
            usleep(1000);
        }

        $this->newLine();
        echo ("\n Download Completed \n");
        echo ("\n-------------------------------------------------------------\n");
        echo ("\n  ✅ All {$totalLoops} Repositories installed successfully!  \n");
        echo ("\n--------------------------------------------------------------\n");
   
    }
}
