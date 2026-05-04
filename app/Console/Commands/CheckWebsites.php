<?php

namespace App\Console\Commands;

use App\Mail\WebsiteDown;
use App\Models\Check;
use App\Models\Website;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

#[Signature('app:check-websites')]
#[Description('Check all websites for uptime and send notifications if down')]
class CheckWebsites extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $websites = Website::all();

        foreach ($websites as $website) {
            $this->checkWebsite($website);
        }

        $this->info('Website checks completed.');
    }

    private function checkWebsite(Website $website)
    {
        $start = microtime(true);

        try {
            $response = Http::timeout(10)->get($website->url);
            $isUp = $response->successful();
            $responseTime = microtime(true) - $start;
            $errorMessage = null;
        } catch (\Exception $e) {
            $isUp = false;
            $responseTime = microtime(true) - $start;
            $errorMessage = $e->getMessage();
        }

        // Record the check
        Check::create([
            'website_id' => $website->id,
            'is_up' => $isUp,
            'response_time' => $responseTime,
            'error_message' => $errorMessage,
            'checked_at' => now(),
        ]);

        // Check if this is a new downtime
        if (!$isUp) {
            $lastCheck = $website->checks()->latest('checked_at')->skip(1)->first(); // Skip the one we just created

            if (!$lastCheck || $lastCheck->is_up) {
                // Was up before or no previous check, send email
                Mail::to($website->client->email)->send(new WebsiteDown($website));
                $this->info("Sent down notification for {$website->url}");
            }
        }
    }
}
