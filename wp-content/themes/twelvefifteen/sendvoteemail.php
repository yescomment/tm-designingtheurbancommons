<?php

$entryID = $_POST["entryid"];
$entryTitle = $_POST["entrytitle"];
$entryDesigner = $_POST["entrydesigner"];
$entryURL = $_POST["entryurl"];

$to = "dom.bagnato@nyu.edu";
$subject = "TEST VOTE: Entry #" . $entryID;
$message = <<<ENDOFEMAIL
<html>
<body>
<p>Vote cast for <a href="$entryURL">$entryTitle</a> by $entryDesigner.</p>
<p>This is a test. This is only a test.</p>
</body>
</html>
ENDOFEMAIL;
$headers = <<<ENDOFHEADERS
MIME-Version: 1.0
Content-type: text/html; charset=iso-8859-1
From: D4FS Robot <jf2425@nyu.edu>
ENDOFHEADERS;

/*
mail($to, $subject, $message, $headers);
echo "Done.";
*/
echo "Sorry, voting is over. Democracy is dead.";

?>