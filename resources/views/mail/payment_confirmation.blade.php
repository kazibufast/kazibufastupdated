
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html dir="ltr" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta name="viewport" content="width=device-width" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link rel="icon" type="image/png" sizes="16x16" href="https://sys.kazibufastnet.com/img/kazibu.png">
    <title>KazibuFast Networks</title>
	<link rel="canonical" href="https://sys.kazibufastnet.com" />
</head>

<body style="margin:0px; background: #f8f8f8; ">
    <div width="100%" style="background: rgb(248, 248, 248); padding: 0px; font-family: arial; line-height: 28px; height: 100%; width: 100%; color: rgb(81, 77, 106);">
        <div style="max-width: 700px; padding: 50px 0px; margin: 0px auto; font-size: 14px;">
            <table border="0" cellpadding="0" cellspacing="0" style="width: 100%;">
                <tbody>
                    <tr>
                        <td style="background: rgb(20, 30, 42); padding: 20px; color: rgb(255, 255, 255); font-size: 22px;">  
                            <img src="https://sys.kazibufastnet.com/img/kazibu.png" alt="KazibuFast Networks" style="border: none; height: 120px; width: 120px;"> 
                            
                        </td>
                        <td style="background: rgb(20, 30, 42); padding: 20px; color: rgb(255, 255, 255); font-size: 22px;">KazibuFast Payment Confirmation</td>
                    </tr>
                </tbody>
            </table>
            <div class="">
                <p style="font-weight: bold; font-size: 16px;">Dear Valued Customer,</p>    
                <p>We have received your payment for the month of {{ $month }}. Thank you for settling your account. Below is the summary of your transaction.</p>
            </div>
            <div>
                <div style="width: 100%; margin: 0px auto;"> 
                    <div style="border: 1px solid rgb(221, 221, 221); border-radius: 4px; box-shadow: none;">
                        <div style="padding: 15px;">
                            <div style="background: rgb(255, 255, 255); padding: 10px;">
                                <table style="width: 100%; margin-top: 20px; border-collapse: collapse;">
                                    <tbody><tr>
                                        <td style="text-align: right; padding-bottom: 50px; width: 40%; padding-right: 10px; vertical-align: top;">
                                            <img src="https://staging.tpzan.net/img/kazibu.png" alt="" style="height: 100px; width: 100px; display: block; margin: 0px auto;">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-align: center;">
                                            <h3 style="margin-top: 0px; font-weight: bold; font-family: Arial, sans-serif;">KAZIBUFAST HOTSPOT NET &amp; PISONET</h3>
                                            <h5 style="margin-top: 0px; font-family: Arial, sans-serif;">Address: Brgy. Potohan(corner Cecile Enterprises), Tubigon</h5>
                                            <h5 style="margin-top: 0px; font-family: Arial, sans-serif;">Contact No: 09505358971</h5>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="text-align: center;">
                                            <h4 style="font-weight: bold; font-family: Arial, sans-serif;">Payment Details</h4>
                                        </td>
                                    </tr>
                                </tbody></table>
                                <div style="padding: 0px;">
                                    <table style="width: 100%; border: 1px solid rgb(221, 221, 221); border-collapse: collapse; font-family: Arial, sans-serif;">
                                        <tbody><tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Account Number: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $account_number }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Account Name: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $account_name }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Plan: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $plan }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Transacted By: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $transacted_by }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Due Date: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $due_date }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Payment Mode: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $payment_mode }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Payment Date: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $payment_date }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Previous Balance</td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $prev_balance }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Current Charges: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $current_charges }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Total Amount Due: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $amount_due }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Discount: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $discount }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Penalty: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $penalty }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Paid Amount: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $amount_paid }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; color: rgb(52, 58, 64); border: 1px solid rgb(221, 221, 221); padding: 8px;">Balance: </td>
                                            <td style="font-weight: bold; border: 1px solid rgb(221, 221, 221); padding: 8px;">{{ $balance }}</td>
                                        </tr>
                                    </tbody></table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="">
                <p style="font-size: 12px;"><em><b style="color: #000;">Payment Confirmation:</b>We have successfully received your payment. Thank you for keeping your account up to date.</em></p>
                <div style="margin-top: 30px;"><b style="font-size:12px;">This is a system generated mail. For concerns send direct message to <a href="mailto:kazibufast@gmail.com">kazibufast@gmail.com</a></b></div>
            </div>
        </div>
    </div>
</body>

</html>