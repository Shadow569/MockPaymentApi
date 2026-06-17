<?php

require_once __DIR__ . "/../vendor/autoload.php";

if(php_sapi_name() == 'cli'){
    unset($argv[0]);
    $request = [];
    foreach ($argv as $param){
        $paramName = explode('=', $param)[0];
        $paramValue = explode('=', $param)[1];
        $paramName = str_replace(['--', '-', 'df', 'dt'], ['', '', 'date_from', 'date_to'], $paramName);
        $request[$paramName] = $paramValue;
    }

    $merchantModel = new \App\Payments\Models\Merchant();

    $transactionsModel = new \App\Payments\Models\Transaction();
    $transactions = $transactionsModel->list([
        [
            ['column' => 'transaction_date', 'operator' => '>=', 'value' => $request['date_from']],
            ['column' => 'transaction_date', 'operator' => '<=', 'value' => $request['date_to']],
            ['column' => 'status', 'operator' => '=', 'value' => 'approved']
        ]
    ]);

    $transactionsByMerchant = [];

    foreach ($transactions as $transaction){
        $transactionsByMerchant[$transaction['merchant_id']] = $transaction;
    }

    $dateFromFormatted = (new DateTime($request['date_from']))->format('d/m/Y');
    $dateToFormatted = (new DateTime($request['date_to']))->format('d/m/Y');


    foreach ($transactionsByMerchant as $merchantId => $transactionBatch){
        $emailTo = $merchantModel->get($merchantId)['email'];

        $subject = "Merchant payment statement";
        $emailBody = "<h4>Payment Report</h4>
                  <p>These are the payments that have been received between <b>$dateFromFormatted</b> and <b>$dateToFormatted</b></p>
                  <table>
                     <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount(€)</th>
                        </tr> 
                    </thead>
                    <tbody>
                 ";

        foreach ($transactionBatch as $transaction){
            $dateFormatted = (new DateTime($transaction['transaction_date']))->format('d/m/Y');
            $emailBody .= "
                        <tr>
                            <td>$dateFormatted</td>
                            <td>{$transaction['amount']}</td>
                        </tr>
                      ";
        }

        $emailBody .= "
                    </tbody>
                    </table>
                  ";

        $mailer = new \App\Mailer\Services\Transport();
        $mailer->sendMail($emailBody, $subject, $emailTo);
    }
}