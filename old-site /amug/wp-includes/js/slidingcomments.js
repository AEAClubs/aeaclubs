var $j = jQuery.noConflict();

function callshowhide(elemid,btnid) {

    if(document.getElementById(btnid).value == "+") {

        showelem(elemid,btnid);

        //showlist(elemid);

    }

    else if(document.getElementById(btnid).value == "-") {

        hideelem(elemid,btnid);

        //hidelist(elemid);

    }

}



//Without JQuery

function showlist(elemid,btnid) {

    document.getElementById(btnid).value='-';

    document.getElementById(elemid).style.display = "block";

}



function hidelist(elemid,btnid) {

    document.getElementById(btnid).value='+';

    document.getElementById(elemid).style.display = "none";

}



//With JQuery

function showelem(elemid,btnid) {

    document.getElementById(btnid).value='-';

    var eid = "#" + elemid;

    $j(eid).slideDown("slow");

}



function hideelem(elemid,btnid) {

    document.getElementById(btnid).value='+';

    var eid = "#" + elemid;

    $j(eid).slideUp("slow");

}