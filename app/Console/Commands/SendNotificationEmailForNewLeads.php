<?php

namespace App\Console\Commands;

use App\Mail\NewLeadsNotificationMail;
use App\Models\Lead;
use App\Models\SiteSetting;
use App\Models\User;
use DateTime;
use Illuminate\Console\Command;

class SendNotificationEmailForNewLeads extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Mails:NotificationForNewLeads';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks for the unassigned leads and sends a notifications to those who are responsible for assigning them to the salespeople';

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
        $unassigned_leads_count = Lead::where("sales_employee_id", null)->count();
        $site_settings = SiteSetting::first();
        if($unassigned_leads_count > 0){
            $salespeople_supervisors = User::select("email", "role_id", "suspended")
            ->where("suspended", "!=", '1')
            ->where("role_id", $site_settings->sales_managers_role_id)
            ->get()
            ->pluck("email");
            $details['title'] = 'New Leads';
            if($unassigned_leads_count == 1){
                $details['body'] = 'There is ' . $unassigned_leads_count . ' lead that hasn\'t been assigned to any salesperson yet. This is according to the last automatic check at ' . date("H:i") . ' on '. date('d-M-Y');
            }else{
                $details['body'] = 'There are ' . $unassigned_leads_count . ' leads that haven\'t been assigned to any salesperson yet. This is according to the last automatic check at ' . date("H:i") . ' on '. date('d-M-Y');;
            }
            \Mail::to($salespeople_supervisors)->send(new NewLeadsNotificationMail($details));
        }
        
    }
}
