<?php
if(!empty($_GET['session_id'])){
    session_start();
    require "../vendor/autoload.php";
    require __DIR__ ."/../database/db_config.php";
    require_once "config.php";

    try{
        $checkout_session = \Stripe\Checkout\Session::retrieve($_GET['session_id']);
        $customer_email = $checkout_session->customer_details->email;

        $paymentIntent = \Stripe\PaymentIntent::retrieve($checkout_session->payment_intent);

        if($paymentIntent->status === 'succeeded'){
            $transaction_id = $paymentIntent->id;

            $check = $savienojums->prepare("SELECT id FROM it_pro_lietotaji WHERE maksajuma_reference = ?");
            $check->bind_param("s", $transaction_id);
            $check->execute();
            $check->store_result();

            if($check->num_rows == 0){

                $purchase_time = new DateTime();
                $expiry_time = clone $purchase_time;
                $expiry_time->modify('+30 days');

                $purchase_str = $purchase_time->format('Y-m-d H:i:s');
                $expiry_str = $expiry_time->format('Y-m-d H:i:s');

                $sql = $savienojums->prepare(" INSERT INTO it_pro_lietotaji (epasts, maksajuma_reference, laiks, termins) VALUES (?,?,?,?)");

                $sql->bind_param("ssss", $customer_email, $transaction_id, $purchase_str, $expiry_str);
                $sql->execute();
                $sql->close();
            }

            $check->close();
            $_SESSION['pazinojums'] = "payment_success";
            $_SESSION['customer_email'] = $customer_email;
            $_SESSION['transaction_id'] = $transaction_id; 

        }else{
            $_SESSION['pazinojums'] = "payment-error";
        }

        $savienojums->close();

    }catch(Exception $e){
        $_SESSION['pazinojums'] = "payment-empty";
    }

    header("Location: ../");
}
?>