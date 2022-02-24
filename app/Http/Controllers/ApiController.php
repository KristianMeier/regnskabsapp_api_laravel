<?php

namespace App\Http\Controllers;

use App\Models\TransactionDatabase;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function return_all_transactions_in_json(){

        return TransactionDatabase::all();
    }

    public function create_transaction_from_user_input(Request $input_data_from_user){

        $this->validate($input_data_from_user, [
            'description' => 'required',
            'amount' => 'required',
            'receipt_date' => 'required',
        ]);

        $database_object = new TransactionDatabase();

        $database_object->description = $input_data_from_user->input('description');
        $database_object->amount = $input_data_from_user->input('amount');
        $database_object->receipt_date = $input_data_from_user->input('receipt_date');

        $database_object->save();

        return $database_object;

    }
}
