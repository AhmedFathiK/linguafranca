<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\FinancialTransaction;
use App\Models\Lead;
use App\Models\Lesson;
use App\Models\Receipt;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use stdClass;

class DashboardController extends Controller
{
    public function getStatistics(){

        $hasAbility = hasAbility(["view_dashboard_stats", 'edit_leads', 'follow_up_leads', 'view_leads_history'], "get_all");
        $stats = new stdClass;
        $today = Carbon::today()->format('Y-m-d');
        $startOfLastWeek = Carbon::now()->startOfWeek(Carbon::SATURDAY)->subDays(7)->format('Y-m-d');
        $endOfLastWeek = Carbon::now()->endOfWeek(Carbon::FRIDAY)->format('Y-m-d');
        $startOfThisWeek = Carbon::now()->startOfWeek(Carbon::SATURDAY);

        $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d');
        $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d');
        $startOfThisMonth = Carbon::now()->startOfMonth()->format('Y-m-d');

        ###################################### New Enrolments #######################################
            $stats->new_enrolments_this_month = CoursesUser::whereDate("created_at", "<=", $today)
                ->whereDate("created_at", ">=", $startOfThisMonth)
                ->count();

            $stats->new_enrolments_last_month = CoursesUser::whereDate("created_at", ">=", $startOfLastMonth)
                ->whereDate("created_at", "<=", $endOfLastMonth)
                ->count();

            //show line chart of enrolments for the last 14 days (array of dates of the last 14 days)
            $last_30_days_dates_and_enrolments = collect();
            foreach( range( -29, 0 ) AS $i ) {
                $date = Carbon::now()->addDays( $i )->format( 'd M, Y' );
                $last_30_days_dates_and_enrolments->put( $date, 0);
            }

            $last_30_days_enrolments =  CoursesUser::select("id", "created_at")
            ->whereDate("created_at", ">=", Carbon::today()->subDays(30)->format('Y-m-d'))
            ->whereDate("created_at", "<=", Carbon::today()->format('Y-m-d'))
            ->get()
            ->groupBy('created_at')
            ->map
            ->count();

            $last_30_days_dates_and_enrolments = $last_30_days_dates_and_enrolments->merge($last_30_days_enrolments)->values()->toArray();
            $stats->last_30_days_enrolments_by_day = implode(",", $last_30_days_dates_and_enrolments);
        ################################### End New Enrolments #######################################

        ###################################### Net Income #######################################
        
            $transactions_this_month = FinancialTransaction::select("id", "amount", "created_at", "in_out", "confirmed")
                                                                    ->where("confirmed", 1)
                                                                    ->whereDate("created_at", ">=", $startOfThisMonth)
                                                                    ->where("type", "!=", "withdraw")
                                                                    ->get()
                                                                    ->groupBy(function($data){
                                                                        return date("Y-m-d",strtotime($data->created_at));
                                                                    })
                                                                    ->map
                                                                    ->sum("amount");
            $transactions_last_month = FinancialTransaction::select("id", "amount", "created_at", "in_out", "confirmed")
                                                                    ->where("confirmed", 1)
                                                                    ->where("type", "!=", "withdraw")
                                                                    ->whereDate("created_at", ">=", $startOfLastMonth)
                                                                    ->whereDate("created_at", "<=", $endOfLastMonth)
                                                                    ->get()
                                                                    ->groupBy(function($data){
                                                                        return date("Y-m-d",strtotime($data->created_at));
                                                                    })
                                                                    ->map
                                                                    ->sum("amount");
            $stats->net_income_this_month = $transactions_this_month->sum();
            $stats->net_income_last_month = $transactions_last_month->sum();
            if($stats->net_income_last_month != 0){
                $net_income_increase = $stats->net_income_this_month - $stats->net_income_last_month;
                $stats->net_income_change_percentage = round($net_income_increase / abs($stats->net_income_last_month) * 100, 2);
            }
            //show line chart of net income for the last 30 days
            $last_30_days_dates_with_net_income = collect();
            foreach( range( -29, 0 ) AS $i ) {
                $date = Carbon::now()->addDays( $i )->format( 'Y-m-d' );
                $last_30_days_dates_with_net_income->put( $date, 0);
            }
            $last_30_days_transactions =FinancialTransaction::select("id", "amount", "created_at", "in_out", "confirmed")
                ->where("confirmed", 1)
                ->whereDate("created_at", ">=", Carbon::today()->subDays(30)->format('Y-m-d'))
                ->whereDate("created_at", "<=", Carbon::today()->format('Y-m-d'))
                ->where("type", "!=", "withdraw")
                ->get()
                ->groupBy(function($data){
                    return date("Y-m-d",strtotime($data->created_at));
                })
                ->map
                ->sum("amount");
            $last_30_days_dates_with_net_income = $last_30_days_dates_with_net_income->merge($last_30_days_transactions)->values()->toArray();
            $stats->last_30_days_dates_with_net_income = implode(",", $last_30_days_dates_with_net_income);

        #####################################End Net Income #####################################

        ###################################### <New_Leads> #######################################
            $stats->new_leads_this_month = Lead::whereDate("created_at", ">=", $startOfThisMonth)
            ->count();
            $stats->new_leads_last_month = Lead::whereDate("created_at", ">=", $startOfLastMonth)
            ->whereDate("created_at", "<=", $endOfLastMonth)
            ->count();

            //show line chart of enrolments for the last 30 days (array of dates of the last 30 days)
            $last_30_days_dates_and_leads = collect();
            foreach( range( -29, 0 ) AS $i ) {
                $date = Carbon::now()->addDays( $i )->format( 'd M, Y' );
                $last_30_days_dates_and_leads->put( $date, 0);
            }

            $last_30_days_leads = Lead::select("id", "created_at")
            ->whereDate("created_at", ">=", Carbon::today()->subDays(30)->format('Y-m-d'))
            ->whereDate("created_at", "<=", Carbon::today()->format('Y-m-d'))
            ->get()
            ->groupBy('created_at')
            ->map
            ->count();

            $last_30_days_dates_and_leads = $last_30_days_dates_and_leads->merge($last_30_days_leads)->values()->toArray();
            $stats->last_30_days_leads_by_day = implode(",", $last_30_days_dates_and_leads);
        ###################################### </New_Leads> ######################################

        $stats->uncollected_money = Receipt::select('id', "remaining")->where("remaining", "!=", "0")->sum("remaining");
        $stats->active_students = CoursesUser::where("state", "active")->count();
        $stats->total_students = CoursesUser::count();

        $lead_employees_with_leads = Lead::whereHas('sales_employee', function($q)
        {
            $q->where('suspended', "!=", 1);
        
        })->with("sales_employee:id,first_name,surname")->get()->groupBy('sales_employee_id');
        $sales_employees_stats = collect([]);
        foreach ($lead_employees_with_leads as $key => $employee_leads) {
            $sales_employees_stats->push([
                "sales_employee_id" => $key, 
                "all_leads_count" => $employee_leads->count(),
                "done_leads_count" => $employee_leads->where("state", "Done")->count(),
                "sales_employee_name" => $employee_leads[0]["sales_employee"]["fullname"],
                "score" => round($employee_leads->where("state", "Done")->count() / $employee_leads->count() * 100, 2)
            ]);
        }
        $stats->sales_employees_stats = $sales_employees_stats->sortByDesc("score");
        return view('cp.dashboard', compact('stats', 'hasAbility'));

    }
}
