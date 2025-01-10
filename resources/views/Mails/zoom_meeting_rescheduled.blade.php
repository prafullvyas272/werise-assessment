<!DOCTYPE html>
<html>
<head><title>Unify</title></head>
<body marginheight="0" marginwidth="0" topmargin="0">
<div style="border:none;width:100%;background-color:#dcb4e6;color:#333;font-family:Arial;font-size:14px;">
    <div style="max-width:500px;margin:auto;background:#dcb4e6;padding:20px">
        <img src="https://useunify.com/assets/images/logo.png" width="100px" style="margin:auto;display:block" alt="">
    </div>
    <div style="padding:30px 20px 20px 20px;max-width:500px;margin:0px auto;background-color:#ffffff;">
        <div style="font-size:24px;font-family:Arial; text-align:center; font-weight:bold">
            <h3>Zoom Meeting Rescheduled</h3>
            <p>Dear {{ $meetingDetails['participant_name'] }},</p>
            
            <p>The Zoom meeting titled "<strong>{{ $meetingDetails['meeting_title'] }}</strong>" has been rescheduled. Here are the new details:</p>
            
            <p><strong>New Date and Time:</strong> {{ $meetingDetails['new_start_time'] }}</p>
            <p><strong>Meeting ID:</strong> {{ $meetingDetails['meeting_id'] }}</p>
        </div>
        <div style="margin: 50px 0px; text-align: center">
            <p style="padding-bottom: 20px">You can join the meeting using the following link:</p>
            <a href="{{ $meetingDetails['meeting_url'] }}" style="text-decoration:none;;margin:auto auto ; ;text-align:center;color:white; background-color:#170048; padding:20px 40px; border-radius:45px;"> Join Now </a>
        </div>
    </div>
    <div style="text-align:center;color:#222;padding:10px 0 20px 0;font-size:12px;font-family:Arial;">
        If you have any questions or need assistance, feel free <br>
        to reach out to our support team at <a href="mailto:support@useunify.com">support@useunify.com</a>
    </div>
</div>
</body>
</html>