<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EStore\User;
use App\Models\Income;
use App\Models\LendingLog;
use App\Models\LogActivity;
use App\Models\MemberExtra;
use App\Models\Transaction;
use App\Models\UserWallet;
use App\Models\WithdrawTransaction;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\RoiTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\General;
use App\Models\KycRequest;
use App\Models\Question;

class ReportController extends Controller
{
    public function roiBonus(Request $request)
    {


        $validator = Validator::make($request->all(), [

            'user_id' => ['required'],


        ]);

        // 🛑 If validation fails, return JSON with error

        if ($validator->fails()) {

            return response()->json([

                'status' => '422',

                'msg' => $validator->errors()->first(),

            ], 422);
        }

        $status = 201;

        $msg = 'Failed';

        $error = '';

        $transactions = RoiTransaction::where('user_id', $request->user_id)->get();

        if ($transactions->isEmpty()) {

            $msg = 'User not found';
        } else {

            $status = 200;

            $msg = 'Data fetched successfully';
        }

        return response()->json(
            array(
                'status' => $status,
                'msg' => $msg,
                'data' => $transactions,
            )
        );
    }


    public function transation(Request $request)
    {


        $validator = Validator::make($request->all(), [

            'user_id' => ['required'],


        ]);

        // 🛑 If validation fails, return JSON with error

        if ($validator->fails()) {

            return response()->json([

                'status' => '422',

                'msg' => $validator->errors()->first(),

            ], 422);
        }

        $status = 201;

        $msg = 'Failed';

        $error = '';

        $transactions = Transaction::where('user_id', $request->user_id)
            ->select('trans_id', 'amount', 'description', 'created_at')
            ->get();


        if ($transactions->isEmpty()) {

            $msg = 'User not found';
        } else {

            $status = 200;

            $msg = 'Data fetched successfully';
        }

        return response()->json(
            array(
                'status' => $status,
                'msg' => $msg,
                'data' => $transactions,
            )
        );
    }



    public function myreferrals(Request $request)
    {


        $validator = Validator::make($request->all(), [

            'user_id' => ['required'],


        ]);

        // 🛑 If validation fails, return JSON with error

        if ($validator->fails()) {

            return response()->json([

                'status' => '422',

                'msg' => $validator->errors()->first(),

            ], 422);
        }

        $status = 201;

        $msg = 'Failed';

        $error = '';

        //    $user = User::select('users.*', 'member_extras.left_total_bv', 'member_extras.right_total_bv')->join('member_extras', 'users.id', 'member_extras.user_id')->where('users.referral_id',$request->user_id)->where('users.id', '!=', '1')->orderBy('users.id', 'asc')->get();



        $user = User::select(
            'users.username',
            'users.wallet_address',
            'member_extras.position',

            'member_extras.left_total_bv',
            'member_extras.right_total_bv',
            'users.created_at'
        )
            ->join('member_extras', 'users.id', '=', 'member_extras.user_id')
            ->where('users.referral_id', $request->user_id)
            ->where('users.id', '!=', 1)
            ->orderBy('users.id', 'asc')
            ->get();





        if ($user->isEmpty()) {

            $msg = 'User not found';
        } else {

            $status = 200;

            $msg = 'Data fetched successfully';
        }

        return response()->json(
            array(
                'status' => $status,
                'msg' => $msg,
                'data' => $user,
            )
        );
    }




    public function pack_order(Request $request)
    {


        $validator = Validator::make($request->all(), [

            'user_id' => ['required'],


        ]);

        // 🛑 If validation fails, return JSON with error

        if ($validator->fails()) {

            return response()->json([

                'status' => '422',

                'msg' => $validator->errors()->first(),

            ], 422);
        }

        $status = 201;

        $msg = 'Failed';

        $error = '';


        $lending_log = LendingLog::where('user_id', $request->user_id)
            ->latest()->select('package_name', 'lend_amount', 'payment_method', 'status', 'created_at')->get();





        if ($lending_log->isEmpty()) {

            $msg = 'Data not found';
        } else {

            $status = 200;

            $msg = 'Data fetched successfully';
        }

        return response()->json(
            array(
                'status' => $status,
                'msg' => $msg,
                'data' => $lending_log,
            )
        );
    }




    public function withdraw(Request $request)
    {


        $validator = Validator::make($request->all(), [

            'user_id' => ['required'],


        ]);

        // 🛑 If validation fails, return JSON with error

        if ($validator->fails()) {

            return response()->json([

                'status' => '422',

                'msg' => $validator->errors()->first(),

            ], 422);
        }

        $status = 201;

        $msg = 'Failed';

        $error = '';



        $logs = WithdrawTransaction::where(['user_id' => $request->user_id, 'status' => 0])->orderBy('created_at', 'desc')->get();





        if ($logs->isEmpty()) {

            $msg = 'Data not found';
        } else {

            $status = 200;

            $msg = 'Data fetched successfully';
        }

        return response()->json(
            array(
                'status' => $status,
                'msg' => $msg,
                'data' => $logs,
            )
        );
    }




    public function withdraw_history(Request $request)
    {


        $validator = Validator::make($request->all(), [

            'user_id' => ['required'],


        ]);

        // 🛑 If validation fails, return JSON with error

        if ($validator->fails()) {

            return response()->json([

                'status' => '422',

                'msg' => $validator->errors()->first(),

            ], 422);
        }

        $status = 201;

        $msg = 'Failed';

        $error = '';




        $whistory = WithdrawTransaction::where(['user_id' => $request->user_id, 'status' => 1])->orderBy('created_at', 'desc')->get();





        if ($whistory->isEmpty()) {

            $msg = 'Data not found';
        } else {

            $status = 200;

            $msg = 'Data fetched successfully';
        }

        return response()->json(
            array(
                'status' => $status,
                'msg' => $msg,
                'data' => $whistory,
            )
        );
    }



    public function dashboard_data(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'user_id' => ['required', 'exists:users,id'],
        ]);

        // 🛑 If validation fails, return JSON with error

        if ($validator->fails()) {

            return response()->json([

                'status' => '422',

                'msg' => $validator->errors()->first(),

            ], 422);
        }

        $status = 201;

        $msg = 'Failed';

        $error = '';




        $left_today_business = 0;
        $right_today_business = 0;
        $today = date('Y-m-d');
        $left_users = getDownlineByPos($request->user_id, 'L');
        $right_users = getDownlineByPos($request->user_id, 'R');

        if (count($left_users) > 0) {
            foreach ($left_users[0] as $lu) {
                $this_lend_amount = LendingLog::where('user_id', $lu)->whereDate('created_at', $today)->sum('lend_amount');
                $left_today_business += $this_lend_amount;
            }
        }
        if (count($right_users) > 0) {
            foreach ($right_users[0] as $ru) {
                $this_lend_amount = LendingLog::where('user_id', $ru)->whereDate('created_at', $today)->sum('lend_amount');
                $right_today_business += $this_lend_amount;
            }
        }





        $data['users'] = User::where('id', $request->user_id)->select('username', 'first_name', 'email', 'left_team', 'right_team', 'created_at')->first();

        $data['binary'] = MemberExtra::where('user_id', $request->user_id)->select('left_total_bv', 'right_total_bv')->first();
        $data['binary']['today_left_business'] = $left_today_business;
        $data['binary']['today_right_business'] = $right_today_business;

        $data['user_wallet'] = UserWallet::where('user_id', $request->user_id)->select('referral_wallet', 'passive_wallet', 'royalty_wallet', 'matching_wallet', 'roi_wallet', 'withdrawl_wallet', 'deposit_wallet', 'capping_5x', 'total_earning')->first();

        $data['trans'] = Transaction::where('user_id', $request->user_id)->orderBy('updated_at', 'desc')->limit(5)->select('trans_id', 'amount', 'description')->get();

        if (!isset($data)) {

            $msg = 'Data not found';
        } else {

            $status = 200;

            $msg = 'Data fetched successfully';
        }

        return response()->json(
            array(
                'status' => $status,
                'msg' => $msg,
                'data' => $data,
            )
        );
    }





    public function support(Request $request)
    {


        $validator = Validator::make($request->all(), [

            'user_id' => ['required'],


        ]);

        // 🛑 If validation fails, return JSON with error

        if ($validator->fails()) {

            return response()->json([

                'status' => '422',

                'msg' => $validator->errors()->first(),

            ], 422);
        }

        $status = 201;

        $msg = 'Failed';

        $error = '';



        $data = Ticket::where('customer_id', $request->user_id)
            ->orderBy('id', 'desc')->get();



        if ($data->isEmpty()) {

            $msg = 'Data not found';
        } else {

            $status = 200;

            $msg = 'Data fetched successfully';
        }

        return response()->json(
            array(
                'status' => $status,
                'msg' => $msg,
                'data' => $data,
            )
        );
    }






    public function store_ticket(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'  => ['required', 'exists:users,id'],
            'subject'  => ['required'],
            'message'  => ['required', 'max:200'],
            'gallary.*' => ['file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:2048'], // Optional: adjust file rules
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => '422',
                'msg'    => $validator->errors()->first(),
            ], 422);
        }

        $status = 201;
        $msg = 'Failed';
        $ticketData = null;

        try {
            // Generate unique ticket code
            $ticket_code = substr(strtoupper(md5(uniqid(rand(), true))), 0, 8);

            // Create Ticket
            $ticket = Ticket::create([
                'subject'     => $request->subject,
                'ticket'      => $ticket_code,
                'customer_id' => $request->user_id,
            ]);

            // Create First Comment
            $comment = new TicketComment();
            $comment->ticket_id = $ticket_code;
            $comment->type = 1; // 1 = customer
            $comment->comment = $request->message;

            // Handle file uploads
            if ($request->hasFile('gallary')) {
                $gallary = [];
                foreach ($request->file('gallary') as $file) {
                    $name = rand(100000, 999999) . '.' . $file->extension();
                    $file->move(public_path('uploads/support'), $name);
                    $gallary[] = $name;
                }
                $comment->files = json_encode($gallary);
            }

            $comment->save();

            $status = 200;
            $msg = 'Ticket created successfully';
            $ticketData = $ticket;
        } catch (\Exception $e) {
            $msg = 'Something went wrong: ' . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'msg'    => $msg,
            'data'   => $ticketData,
        ]);
    }





    public function userData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => ['required'],
        ]);

        // 🛑 If validation fails, return JSON with error
        if ($validator->fails()) {
            return response()->json([
                'status' => '422',
                'msg' => $validator->errors()->first(),
            ], 422);
        }

        $status = 201;
        $msg = 'Failed';
        $error = '';
        $user = null;

        try {
            $user = User::findOrFail($request->user_id);
            $referral = User::find($user->referral_id);
            $user['sponsor_id'] = $referral->username;
            $user['sponsor_name'] = $referral->first_name;
            $status = 200;
            $msg = 'Data fetched successfully';
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            $msg = 'User not found';
        }

        return response()->json([
            'status' => $status,
            'msg' => $msg,
            'data' => $user,
        ]);
    }




    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => ['required', 'exists:users,id'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => '422',
                'msg'    => $validator->errors()->first(),
            ], 422);
        }

        $user = User::find($request->user_id);

        $otp = rand(100000, 999999);
        $user->otp = $otp;
        // $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        // send email
        // Mail::to($user->email)->send(new SendOtpMail($otp));






        $message = '<p style="font-family: sans-serif; font-size: 14px; margin: 0; margin-bottom: 15px;">
    You requested a password reset. Use the following OTP to proceed.
</p>';

        $message .= '<div style="width: 100%; text-align: center; margin: 20px 0;">
    <b style="font-family: sans-serif; font-size: 24px; font-weight: bold; color: #2d3748;">' . $otp . '</b>
</div>';

        $message .= '<p style="font-family: sans-serif; font-size: 14px; margin: 0; margin-bottom: 15px;">
    If you didn’t request this, please ignore this email.
</p>';

        $message .= '<p style="font-family: sans-serif; font-size: 14px; color: red; margin: 0;">
    For your security, never share your OTP with anyone.
</p>';

        // send email
        send_email($user->email, 'Password Reset Requested', $user->first_name, $message);



        return response()->json([
            'status' => '200',
            'msg'    => 'OTP sent successfully to your email',
        ]);
    }


    public function updatepassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'       => ['required', 'exists:users,id'],
            'otp' => ['required', 'integer'], // OTP required
            'old_password'  => ['required'],
            'password'      => ['required', 'min:6', 'max:15', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => '422',
                'msg'    => $validator->errors()->first(),
            ], 422);
        }

        $user = User::find($request->user_id);

        // ✅ Check OTP
        if ($user->otp != $request->otp) {
            return response()->json([
                'status' => '201',
                'msg'    => 'Invalid OTP. Please try again.',
            ]);
        }

        // ❌ Check old password
        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'status' => '201',
                'msg'    => 'Your old password does not match. Please try again.',
            ]);
        }

        // ❌ Same password check
        if ($request->old_password === $request->password) {
            return response()->json([
                'status' => '201',
                'msg'    => 'New password cannot be the same as your current password. Please choose a different password.',
            ]);
        }

        // ✅ Update password
        $user->password = Hash::make($request->password);
        $user->otp = null; // clear OTP
        // $user->otp_expires_at = null;
        $user->save();

        return response()->json([
            'status' => '200',
            'msg'    => 'Password updated successfully',
        ]);
    }



    public function toggle2FA(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => ['required', 'exists:users,id'],
            'status'  => ['required', 'in:enable,disable'], // optional: restrict valid values
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'msg'    => $validator->errors()->first(),
            ]);
        }

        $user = User::find($request->user_id);
        $user->two_factor_authentication = $request->status; // will be "enable" or "disable"
        $user->save();

        return response()->json([
            'status' => 200,
            'msg'    => $request->status === 'enable'
                ? 'Two Factor Authentication has been enabled successfully.'
                : 'Two Factor Authentication has been disabled successfully.',
        ]);
    }



    public function getGeneralSettings()
    {
        $general = General::first();

        if (!$general) {
            return response()->json([
                'status' => 404,
                'msg'    => 'General settings not found',
                'data'   => null,
            ]);
        }

        $data = [
            'web_title'         => $general->web_title,
            'currency'          => $general->currency,
            'logo'              => asset('public/uploads/logo/' . $general->logo),
            'icon'              => asset('public/uploads/logo/' . $general->icon),

            'welcome_template'  => $general->welcome_template,
            'website_template'  => $general->website_template,
            'legal_template'    => $general->legal_template,
        ];

        return response()->json([
            'status' => 200,
            'msg'    => 'General settings fetched successfully',
            'data'   => $data,
        ]);
    }


    public function getKycRequest(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => ['required', 'exists:users,id'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'msg'    => $validator->errors()->first(),
                'data'   => null,
            ]);
        }

        $kycRecords = KycRequest::where('user_id', $request->user_id)
            ->orderBy('id', 'desc')
            ->get();

        if ($kycRecords->isEmpty()) {
            return response()->json([
                'status' => 404,
                'msg'    => 'KYC request not found',
                'data'   => null,
            ]);
        }

        $data = $kycRecords->map(function ($kyc) {
            return [
                'dob'            => $kyc->dob,
                'adhaar_number'  => $kyc->adhaar_number,
                'adhaar_front'   => asset('public/uploads/doc/' . $kyc->adhaar_front),
                'description'    => $kyc->description,
                'status'         => $kyc->status,
                'created_at'     => $kyc->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'status' => 200,
            'msg'    => 'KYC requests fetched successfully',
            'data'   => $data,
        ]);
    }



    public function getquestions()
    {
        $qnas = Question::select('id', 'question', 'answer')->get();

        return response()->json([
            'status' => 200,
            'msg'    => 'Q&A list fetched successfully',
            'data'   => $qnas,
        ]);
    }



    public function storeWithdraw(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'msg' => $validator->errors()->first()
            ]);
        }

        $charge = general()->widthraw_fee;
        $user = User::find($request->user_id);
        $userWallet = UserWallet::where('user_id', $user->id)->first();

        if (!$userWallet) {
            return response()->json([
                'status' => 404,
                'msg' => 'User wallet not found.'
            ]);
        }




        $available_balance = $userWallet->withdrawl_wallet;
        $request_amount = $request->amount;
        $total_fee = $request_amount * $charge / 100;
        $amount = $request_amount - $total_fee;
        $total_amount = $request_amount;

        $today = date('Y-m-d');
        $today_withdraw = WithdrawTransaction::where('user_id', $user->id)
            ->whereDate('created_at', $today)
            ->sum('amount');

        // Validations

        if (empty($user->wallet_address)) {
            return response()->json([
                'status' => 400,
                'msg' => "Your wallet address not updated"
            ]);
        }

        if (empty($user->is_kyc == 'yes')) {
            return response()->json([
                'status' => 400,
                'msg' => "Your kyc  address not updated"
            ]);
        }

        if ($request_amount > $available_balance) {
            return response()->json([
                'status' => 400,
                'msg' => "Your wallet balance is low"
            ]);
        }
        
    if ($request_amount < general()->min_withdraw) {
            return response()->json([
                'status' => 400,
                'msg' =>  "Minimum withdraw amount is  " . general()->min_withdraw
            ]);
        }

         if ($request_amount > general()->max_withdraw) {
            return response()->json([
                'status' => 400,
                'msg' =>  "Maximum withdraw amount is  ".general()->max_withdraw
            ]);
        }

        
        // if ($today_withdraw >= $user->capping) {
        //     return response()->json([
        //         'status' => 400,
        //         'msg' => "Your capping limit is already reached for today"
        //     ]);
        // }

        $total = $today_withdraw + $total_amount;
        // if ($total > $user->capping) {
        //     return response()->json([
        //         'status' => 400,
        //         'msg' => "Sorry, your capping limit exceeded. You can't withdraw this amount today."
        //     ]);
        // }

        $trans_id = 'WD' . rand(100000, 999999);

        $withdraw = WithdrawTransaction::create([
            'amount' => $amount,
            'charge' => $total_fee,
            'tds' => 0,
            'total_amount' => $total_amount,
            'method_name' => 'crypto',
            'processing_time' => general()->processing_time,
            'status' => 0,
            'withdraw_id' => $trans_id,
            'user_id' => $user->id,
            'withdraw_wallet' => $user->wallet_address,
        ]);

        $userWallet->withdrawl_wallet -= $total_amount;
        $userWallet->save();

        Transaction::create([
            'user_id' => $user->id,
            'trans_id' => $trans_id,
            'description' => 'Withdraw requested #' . $trans_id,
            'amount' => $total_amount,
            'new_balance' => $userWallet->withdrawl_wallet,
            'type' => 'withdraw',
            'charge' => $total_fee,
            'withdraw_wallet' => $user->wallet_address,
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Withdrawal has been requested successfully',
            'trans_id' => $trans_id,
            'withdrawn_amount' => $amount,
            'charge' => $total_fee,
            'balance' => $userWallet->withdrawl_wallet,
        ]);
    }
}
