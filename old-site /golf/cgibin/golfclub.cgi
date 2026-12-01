#!/usr/local/bin/perl

$true = -1;
$false = 0;

$OK = $true;
$NotOK = $false;

$MailProgram = "/usr/local/bin/sendmail -t -n -oi";

$sequence[1] = "first golfer\'s";
$sequence[2] = "second golfer\'s";
$sequence[3] = "third golfer\'s";
$sequence[4] = "fourth golfer\'s";
$sequence[5] = "group\'s";

$FeeDescription{'fee'}   = "greens fee";
$FeeDescription{'bb'}    = "optional best ball fee";
$FeeDescription{'skins'} = "optional skins fee";
$FeeDescription{'dues'}  = "one day membership fee";
$FeeDescription{'total'} = "total fee";

$communications = "JPrazak\@dc.rr.com";
# $president      = "Wayne.K.Stuckey\@aero.org";

$TournamentEmail{'jurupahills'}    = $communications;
$TournamentDirector{'jurupahills'} = "Wayne Stuckey";
$TournamentName{'jurupahills'}     = "Jurupa Hills Country Club";

&ParseFormData(*form);

$ThisTournament = $TournamentName{$form{'tournament'}};
$ThisDirector   = $TournamentDirector{$form{'tournament'}};
$DirectorsEmail = $TournamentEmail{$form{'tournament'}};

if ($form{'formtype'} eq "membership") {
	&CheckMembershipData;
	$EmailMessage = &CreateMembershipEmail;
	&CreateMembershipHtml;
	&SendMembershipEmail($EmailMessage);
} elsif ($form{'formtype'} eq "tournament") {
	&CheckTournamentData;
	$EmailMessage = &CreateTournamentEmail;
	&CreateTournamentHtml;
	&SendTournamentEmail($EmailMessage);
} else {
	&PrintError("Incorrect Form Type");
	exit(1);
}

exit(0);

sub CheckMembershipData {
	my ($corrections) = "";
	
	if ($form{'membername'} eq "") {
		$corrections .= "<li><b>Member\'s Name</b> is missing.\n"
	}

	if ($form{'hometelephone'} eq "" && $form{'worktelephone'} eq "" && $form{'emailaddress'} eq "") {
		$corrections .= "<li>Please provide either your <b>home telephone number</b>, <b>work telephone number</b>, or <b>e-mail address</b>.\n"
	}

	if ($form{'emailaddress'} ne "") {
		if($form{'emailaddress'} !~ /^[-0-9a-z_A-Z\.]+\@[\w\.]+$/ ) {
			$corrections .= "<li>It appears to br a problem with the <b>e-mail address</b>.\n"
		}
	}

	if ($corrections ne "") {
		&PrintHeader("Missing/Incorrect Membership Information");

		print <<CORRECT;
<font face="arial" size="2">
The following information was omitted (or is incorrect) on the \"AEA Golf Club Membership Form\".<br>
<ol>$corrections</ol>
Use the <b>"Back Button"<b> on your browser to return to the \"AEA Golf Club Membership Form\" page, provide the missing information (or correct the information), and resubmit your membership form.
</font>
CORRECT
		&PrintFooter;
		exit(1);
	} else {
		return;
	}
	
}

sub CheckTournamentData {
	my ($corrections) = "";
	
	if ($form{'name1'} . $form{'name2'} . $form{'name3'} . $form{'name4'} eq "") {
		$corrections .= "<li>No names have been entered, please include the <b>golfer\'s name(s)</b>.\n"
	}
	
	$corrections .=  &CheckNamesAll( 'name1',  'name2',  'name3',  'name4');
	$corrections .= &CheckMoneysAll(  'fee1',   'fee2',   'fee3',   'fee4');
	$corrections .= &CheckMoneysAll(   'bb1',    'bb2',    'bb3',    'bb4');
	$corrections .= &CheckMoneysAll('skins1', 'skins2', 'skins3', 'skins4');
	$corrections .= &CheckMoneysAll( 'dues1',  'dues2',  'dues3',  'dues4');
	$corrections .= &CheckMoneysAll('total1', 'total2', 'total3', 'total4', total5);

	if (&CheckEmail($form{'pocemail'}) != $OK) {
		$corrections .= "<li>There appears to be a problem with the POC <b>e-mail address</b>.\n"
	}
	if (&CheckTelephone($form{'poctelephone'}) != $OK) {
		$corrections .= "<li>There appears to be a problem with the POC <b>telephone number</b>.\n"
	}
	
	if ($corrections ne "") {
		&PrintHeader("Missing/Incorrect Tournament Signup Information");

		print <<CORRECT;
<font face="arial" size="2">
The following information was omitted (or is incorrect) on the signup form for the AEA Golf Club tournament at $ThisTournament.<br>
<ol>$corrections</ol>
Use the <b>"Back"</b> button on your browser to return to the <b>AEA Golf Club $ThisTournament Tournament Signup Form</b>, provide the missing information (or correct the information), and resubmit the form.
</font><br><br>
<font face="arial" size="1">Note: Problems can arise if data which is not expected, such as unusual characters appear in the information requested. If you believe you have received this message in error, please contact the <a href="mailto:$communications">webmaster.</a></font>
CORRECT
		&PrintFooter;
		exit(1);
	} else {
		return;
	}

}

sub CheckEmail {
	my ($Em) = @_;
	
	if ($Em ne "") {
		if ($Em !~ /^[\-0-9a-z_A-Z\.]+\@[\w\.]+([\ \-0-9a-z_A-Z\.]+\@[\w\.]+)*$/) {
			return $NotOK;
		}
	}
	return $OK;
}

sub CheckMoneysAll {
	my ($corrections) = "";
	my ($i)           = 0;
	my (@param)       = @_;
	
	foreach $_ (@param) {
		if (&CheckMoney($form{$_}) != $OK) {
			$i = chop($_);
			$FeeType = $FeeDescription{$_};
			$corrections .= "<li>There appears to be a problem with the <b>$sequence[$i] $FeeType</b>.\n";
		}
	}
	return $corrections;
}


sub CheckMoney {
	my ($Mn) = @_;
	
	if ($Mn ne "") {
		if ($Mn !~ /^[\$\.\,0-9]+$/) {
			return $NotOK;
		}
	}
	return $OK;
}

sub CheckNamesAll {
	my ($corrections) = "";
	my ($i)           = 0;
	my (@param)       = @_;
	
	foreach $_ (@param) {
		if (&CheckName($form{$_}) != $OK) {
			$i = chop($_);
			$corrections .= "<li>There appears to be a problem with the <b>$sequence[$i] $_</b>.\n";
		}
	}
	return $corrections;
}

sub CheckName {
	my ($Nm) = @_;
	
	if ($Nm ne "") {
		if ($Nm !~ /^[0-9a-z_A-Z\.\,\ \-]+$/) {
			return $NotOK;
		}
	}
	return $OK;
}

sub CheckTelephone {
	my ($Ph) = @_;
	
	if ($Ph ne "") {
		if ($Ph !~ /^[\ \-0-9a-zA-Z\.\(\)]+$/) {
			return $NotOK;
		}
	}
	return $OK;
}

sub CreateMembershipEmail {
	my ($email) = <<EMAIL;
	
        Member Name: $form{'membername'}
            Address: $form{'streetaddress'}
   City, State, Zip: $form{'citystatezip'}
     e-mail Address: $form{'emailaddress'}
     Home Telephone: $form{'hometelephone'}
     Work Telephone: $form{'worktelephone'}
Membership category: $form{'category'}
  Notification Pref: $form{'notify'}
    Employee Number: $form{'employeenumber'}
       Mail Station: $form{'mailstation'}
  Aerospace Contact: $form{'aerocontact'}
EMAIL

	return $email;
}

sub CreateMembershipHtml {

	&PrintHeader("AEA Golf Club Membership Information");
	print <<BODY;
<font face="arial" size="2">The following membership information has been forwarded to the AEA Golf Club.</font>
<pre>$EmailMessage</pre>
<font face="arial" size="2">
Use the <b>\"Back Button\"</b> on your browser to return to the \"AEA Golf Club Membership Form\" page.<br>
Please print it, and return it with your membership dues.<br><br>
<font color="#cc0000"><b>Remember, your membership is not complete until your membership dues are recieved.</b>
</font></font>
BODY

&PrintFooter;

}

sub CreateTournamentEmail {
	my ($email)  = "";
	my ($format) = "";
	my ($mxlen);
	my ($poc)    = "";
	
	$email .= "Group Information\n";
	$email .= "=================\n";
	
	$mxlen = &Maximum(7, length($form{'name1'}), length($form{'name2'}), length($form{'name3'}), length($form{'name4'}))+1;
	$format = "%$mxlen\s %8s %6s %6s %6s %8s\n";
	$email .= sprintf $format, 'Members', 'Green', 'Best', '', '', '';
	$email .= sprintf $format, 'Name',    'Fees',  'Ball', 'Skins', 'Dues', 'Total';
	$email .= sprintf $format, '-----',   '----',  '----', '----',  '----',  '-----';
	if ($form{'name1'} ne "") {
		$email .= sprintf $format, $form{'name1'}, $form{'fee1'}, $form{'bb1'}, $form{'skins1'}, $form{'dues1'}, $form{'total1'}
	}
	if ($form{'name2'} ne "") {
		$email .= sprintf $format, $form{'name2'}, $form{'fee2'}, $form{'bb2'}, $form{'skins2'}, $form{'dues2'}, $form{'total2'};
	}
	if ($form{'name3'} ne "") {
		$email .= sprintf $format, $form{'name3'}, $form{'fee3'}, $form{'bb3'}, $form{'skins3'}, $form{'dues3'}, $form{'total3'};
	}
	if ($form{'name4'} ne "") {
		$email .= sprintf $format, $form{'name4'}, $form{'fee4'}, $form{'bb4'}, $form{'skins4'}, $form{'dues4'}, $form{'total4'};
	}
    $email .= sprintf $format, '', '', '', '', '', '-----';
    $email .= sprintf $format, '', '', '', '', '', $form{'total5'};
	$email .= "\n";
	
	if ($form{'POC'} eq "") {
		$poc = "";
	} else {
		$poc = $form{$form{'POC'}};
	}
	$pocem = $form{'pocemail'};
	$pocph = $form{'poctelephone'};
		
	$email .= "Point of Contact Information\n";
	$email .= "============================\n";
	$email .= "                POC name: $poc\n";
	$email .= " POC telephone number(s): $pocph\n";
	$email .= "           POC e-mail(s): $pocem\n\n";
	
	$email .= "Comments and\/or Special Instructions\n";
	$email .= "====================================\n";
	$email .= $form{'comments'};
	
	return $email;

}

sub CreateTournamentHtml {

	&PrintHeader("AEA Golf Club Tournament Information");
	print <<TOURNAMENTBODY;
<font face="arial" size="2">The following player information has been forwarded to $ThisDirector, the AEA Golf Club Tournament Director for the $ThisTournament tournament.</font>
<pre>$EmailMessage</pre>
<font face="arial" size="2">
Use the <b>\"Back Button\"</b> on your browser to return to the $ThisTournament Tournament Announcement page.<br>
Please print it, and return it with your entry fees.<br><br>
<font color="#cc0000"><b>Remember, your entry is not complete until your entry fees are recieved.</b>
</font></font>
TOURNAMENTBODY

&PrintFooter;

}

sub Maximum {
	my ($mx);
	
	$mx = $_[0];
	foreach $_ (@_) {
		if ($_ > $mx) {
			$mx = $_;
		}
	}
	return $mx;
}

sub ParseFormData {
	local (*FormData) = @_;
	local ($method, $string, @pairs, $pair, $key, $value);
	
	$method = $ENV{'REQUEST_METHOD'};
	
	if ($method eq "GET") {
		$string = $ENV{'QUERY_STRING'};
	} elsif ($method eq "POST") {
		read (STDIN, $string, $ENV{'CONTENT_LENGTH'});
	} else {
		&ReturnError (500, "Server Error", "Server uses unsupported method");
	}
	
	@pairs = split (/&/, $string);

	foreach $pair (@pairs) {
		($key, $value) = split (/=/, $pair);
		$value =~ tr/+/ /;
		$value =~ s/%([\dA-Fa-f][\dA-Fa-f])/pack ("C", hex ($1))/eg;
		if (defined($FormData{$key})) {
			$FormData{$key} = join ("\0", $FormData{$key}, $value);
		} else {
			$FormData{$key} = $value;
		}
	}
}

sub PrintFooter {

	print <<FOOTER;
	
<br>
<center>
<hr size="1">
<br>
</center>
</body>
</html>
FOOTER

}

sub PrintError {
	my ($err) = @_;
	
	&PrintHeader($err);
	print <<BODY;
	
<center>
<h2>$err</h2>
<br><br>
Please report this error to <a href="mailto:$communications">webmaster</a>
</center>
<br><br>
BODY

	&PrintFooter;
	exit;

}

sub PrintHeader {
	my ($title) = @_;
	
	print "Content-type: text/html", "\n\n";
	print <<HEADER;
<html><head><title>$title</title></head>

<body bgcolor="#ffffff">
<center>
<hr size="1">
<table width="100%" bgcolor="#00cc00" cellpadding="5">
<tr>
<td align="center">
<b><font face="arial" size="2" color="#003300">$title</font></b>
</td>
</tr>
</table>
</center><br>

HEADER

	return;
}
	
sub ReturnError	{
	my ($status, $keyword, $message) = @_;
	
	print "Content-type: text/html", "\n";
	print "Status: ", $status, " ", $keyword, "\n\n";
	
	print <<EndError;
	
<html>
<head>
	<title>CGI Program - Unexpected Error</title>
</head>
<body>
<H1>$keyword</h1>
<hr>$message<hr>
Please contact $communications for more information.
</body>
</html>

EndError
		exit(1);
}

sub SendMembershipEmail {
	my ($msg) = @_;
	my ($name) = "AEA Golf Club Web Site";
	
	open (MAIL, "| $MailProgram ") || &PrintError("Can't send e-mail.");

	print MAIL "From: ($name)\n";
	print MAIL "Reply-To: ($name)\n";
	print MAIL "To: $communications\n";
	print MAIL "Subject: AEA Golf Club Membership Information\n\n";
	print MAIL "$msg";

	close(MAIL);

	return;
}

sub SendTournamentEmail {
	my ($msg) = @_;
	my ($name) = "AEA Golf Club Web Site";
	
	open (MAIL, "| $MailProgram ") || &PrintError("Can't send e-mail.");

	print MAIL "From: ($name)\n";
	print MAIL "Reply-To: ($name)\n";
	print MAIL "To: $DirectorsEmail\n";
	print MAIL "Subject: AEA Golf Club $ThisTournament Tournament Entry\n\n";
	print MAIL "$msg";

	close(MAIL);

	return;
}
