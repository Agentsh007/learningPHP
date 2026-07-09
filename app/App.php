<?php

declare(strict_types=1);

// Your Code
function getTransactionFiles(string $dir_path): array
{
    $files = [];
   
    foreach (scandir($dir_path) as $file) {
        if (is_dir($file)) {
            continue;
        }

        $files[] = $dir_path.$file;
    }

    return $files;
}

function getTransaction(string $fileName):array
{
    if (!file_exists($fileName)) {
        trigger_error('File Not Found.', E_USER_NOTICE);
    }

    $file = fopen($fileName, 'r');
    $transactions = [];
    fgetcsv($file);
    while (($transaction = fgetcsv($file)) !== false) {
        $transactions[] = formatTransactions($transaction);
    }

    
    return $transactions;
}
function formatTransactions(array $transaction):array{
       
        $date = $transaction[0];
        $check = $transaction[1];
        $description = $transaction[2];
        $amount = $transaction[3];
        return[
            'date' => $date,
            'check' => $check,
            'description' => $description,
            'amount' => (float)str_replace(['$', ','], '', $amount)
        ];
        
}

function numberFormat(float $amount):string{
    return '$'.$amount;
}
function totalAmount($transactions){
    $totals = ['totalIncome' => 0, 'totalExpense' => 0, 'netTotal'=>0];
    foreach($transactions as $transaction){ 
        if($transaction['amount'] > 0){
            $totals['totalIncome'] += $transaction['amount'];
        }
        else{
            $totals['totalExpense'] +=$transaction['amount'];
           
        }
        $totals['netTotal'] = $totals['totalIncome'] + $totals['totalExpense'];
        }
        return $totals;
}

