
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
    <div width="100%" style="background: #f8f8f8; padding: 0px 0px; font-family:arial; line-height:28px; height:100%;  width: 100%; color: #514d6a;">
        <div style="max-width: 700px; padding:50px 0;  margin: 0px auto; font-size: 14px">
            <table border="0" cellpadding="0" cellspacing="0" style="width: 100%;">
                <tbody>
                    <tr>
                        <td style="background:#141e2a; padding:20px; color:#fff; font-size: 22px;">  
                            <img src="https://sys.kazibufastnet.com/img/kazibu.png" alt="KazibuFast Networks" style="border:none; height: 120px; width: 120px;"> 
                            
                        </td>
                        <td style="background:#141e2a; padding:20px; color:#fff; font-size: 22px;">Ticket #{{ $ticket_number }}</td>
                    </tr>
                </tbody>
            </table>
            <div style="padding: 40px; background: #fff;">
                <table border="0" cellpadding="0" cellspacing="0" style="width: 100%;">
                    <tbody>
                        <tr>
                            <td>
                                <p style="font-weight: bold; font-size: 16px; color: #000;">Date Reported : {{ $date }}</p>
                                <p style="font-weight: bold; font-size: 16px; color: #000;">Subject: {{ $subject }}</p>
                                <p style="font-weight: bold; font-size: 16px; color: #000;">Message: {{ $body }}</p>
                                <br>
                                <p style="font-weight: bold; font-size: 16px;">Account Details </p>
                                
                                <table style="width: 100%;">

                                    <tr>
                                        <td style="width: 30%; font-weight: bold; color: #000;">Account Number</td>
                                        <td style="font-weight: bold; color: #000;">: {{ $subscription }}</td>
                                    </tr>
                                    <tr>
                                        <td style="width: 30%; font-weight: bold; color: #000;">Account Name</td>
                                        <td style="font-weight: bold; color: #000;">: {{ $name }}</td>
                                    </tr>
                                    <tr>
                                        <td style="width: 30%; font-weight: bold; color: #000;">Plan</td>
                                        <td style="font-weight: bold; color: #000;">: {{ $plan }}</td>
                                    </tr>
                                    <tr>
                                        <td style="width: 30%; font-weight: bold; color: #000;">Mobile Number</td>
                                        <td style="font-weight: bold; color: #000;">: <a href="tel:{{ $mobile_number }}">{{ $mobile_number }}</a></td>
                                    </tr>
                                    <tr>
                                        <td style="width: 30%; font-weight: bold; color: #000;">Email</td>
                                        <td style="font-weight: bold; color: #000;">: <a href="mailto:{{ $email }}">{{ $email }}</a></td>
                                    </tr>
                                </table>
                                <br>

                                <div style="margin-top: 30px;"><b style="font-size:12px;">This is a system generated mail. For concerns send direct message to <a href="mailto:kazibufast@gmail.com">kazibufast@gmail.com</a></b></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
</body>

</html>