<?php
//This PHP script assumes that the logged in user is enrolled
//This script can reach data variables externally
//REMEMBER TO PORT THROUGH $LINK!!!!!!!

//require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");



$us_state_abbrevs_names = array(
    'AL' => 'ALABAMA',
    'AK' => 'ALASKA',
    'AS' => 'AMERICAN SAMOA',
    'AZ' => 'ARIZONA',
    'AR' => 'ARKANSAS',
    'CA' => 'CALIFORNIA',
    'CO' => 'COLORADO',
    'CT' => 'CONNECTICUT',
    'DE' => 'DELAWARE',
    'DC' => 'DISTRICT OF COLUMBIA',
    'FM' => 'FEDERATED STATES OF MICRONESIA',
    'FL' => 'FLORIDA',
    'GA' => 'GEORGIA',
    'GU' => 'GUAM GU',
    'HI' => 'HAWAII',
    'ID' => 'IDAHO',
    'IL' => 'ILLINOIS',
    'IN' => 'INDIANA',
    'IA' => 'IOWA',
    'KS' => 'KANSAS',
    'KY' => 'KENTUCKY',
    'LA' => 'LOUISIANA',
    'ME' => 'MAINE',
    'MH' => 'MARSHALL ISLANDS',
    'MD' => 'MARYLAND',
    'MA' => 'MASSACHUSETTS',
    'MI' => 'MICHIGAN',
    'MN' => 'MINNESOTA',
    'MS' => 'MISSISSIPPI',
    'MO' => 'MISSOURI',
    'MT' => 'MONTANA',
    'NE' => 'NEBRASKA',
    'NV' => 'NEVADA',
    'NH' => 'NEW HAMPSHIRE',
    'NJ' => 'NEW JERSEY',
    'NM' => 'NEW MEXICO',
    'NY' => 'NEW YORK',
    'NC' => 'NORTH CAROLINA',
    'ND' => 'NORTH DAKOTA',
    'MP' => 'NORTHERN MARIANA ISLANDS',
    'OH' => 'OHIO',
    'OK' => 'OKLAHOMA',
    'OR' => 'OREGON',
    'PW' => 'PALAU',
    'PA' => 'PENNSYLVANIA',
    'PR' => 'PUERTO RICO',
    'RI' => 'RHODE ISLAND',
    'SC' => 'SOUTH CAROLINA',
    'SD' => 'SOUTH DAKOTA',
    'TN' => 'TENNESSEE',
    'TX' => 'TEXAS',
    'UT' => 'UTAH',
    'VT' => 'VERMONT',
    'VI' => 'VIRGIN ISLANDS',
    'VA' => 'VIRGINIA',
    'WA' => 'WASHINGTON',
    'WV' => 'WEST VIRGINIA',
    'WI' => 'WISCONSIN',
    'WY' => 'WYOMING',
    'INT' => 'INTERNATIONAL'
);


$us_state_names = array_values($us_state_abbrevs_names);
array_unshift($us_state_names, "0-index to 1-index conversion Buffer");

$school_types = ['Public', 'Private', 'Public Charter', 'Public Magnet', 'Online Academy', 'Orphanage', 'Ukranian Refugee Home / Shelter'];

//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                        clubs table                                           //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

function getDomainSituation($link, $domain)
{
    // 1 = domain is district-wide
    // 0 = domain is not district-wide (most likely private school)
    $sql = "SELECT district_wide_email FROM clubs WHERE domain = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_clubid);
    $param_clubid = $domain;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $district_wide_email);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $district_wide_email;
    } elseif (mysqli_stmt_num_rows($stmt) > 1) {
        //More than one rows returned. Domain must be district wide.
        return 1;
    }
}

function getIfServiceWhitelisted($pdo, $service_index, $club_id)
{
    //Index 0 = SAT
    //Index 1 = ACT
    //Index 2 = Subjects
    //Index 3 = Class Help

    $stmt = $pdo->prepare('SELECT whitelisted_services FROM clubs WHERE club_id = ?');
    $stmt->execute([$club_id]);
    $row = $stmt->fetch();
    $stmt->closeCursor();

    if (json_decode($row['whitelisted_services'])[$service_index] == 1) {
        return true;
    } else {
        return false;
    }
}

function checkAccess($pdo, $service_index, $user_id)
{
    //Index 0 = SAT
    //Index 1 = ACT
    //Index 2 = Subjects
    //Index 3 = Class Help

    require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
    $cid = getClubIDfromUserID($pdo, $user_id);

    if(getUserStatus($pdo, $user_id) === "admin"){
        //Admins always have access
        return true;
    }

    //First see if the whitelist is enabled
    if (!getWhiteListBool($pdo, $cid)) {
        //Whitelist is not enabled, so user automatically has access
        return true;
    }

    //Check if the service is whitelisted
    if (getIfServiceWhitelisted($pdo, $service_index, $cid)) {
        //Service is whitelisted, check if the user has access

        $stmt = $pdo->prepare('SELECT whitelist_access FROM users WHERE id = ?');
        $stmt->execute([$user_id]);
        $row = $stmt->fetch();
        $stmt->closeCursor();

        if ($row['whitelist_access'] == 1) {
            return true;
        } else {
            return false;
        }
    } else {
        //The service is not whitelisted, so user automatically has access
        return true;
    }
}

function getClubsCountWithDomain($link, $domain)
{
    //This counts the number of sessions TAIGHT by a ENTIRE CLUB
    $sql = "SELECT COUNT(*) FROM clubs WHERE domain = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_domain);
    $param_domain = $domain;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $output);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $output;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


function getCountClubsWithDomain($link, $domain)
{
    $sql = "SELECT COUNT(*) FROM clubs WHERE domain = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param);
    $param = $domain;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $club_idFunc);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $club_idFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}



function getClubID($link, $domain)
{
    $sql = "SELECT club_id FROM clubs WHERE domain = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_clubid);
    $param_clubid = $domain;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $club_idFunc);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $club_idFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


function getClubIDfromUserID($pdo, $uid)
{
    $stmt = $pdo->prepare('SELECT club_id FROM users WHERE id = ?');
    $stmt->execute([$uid]);
    $row = $stmt->fetch();
    $stmt->closeCursor();

    return $row['club_id'];
}

function getClubIDfromSchoolCode($link, $school_code)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    //Input is rivieraschools.com or 3
    //Do not put something like jietao@rivieraschools.com

    $sql = "SELECT club_id FROM clubs WHERE school_code = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param);
    $param = $school_code;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $club_idFunc);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $club_idFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


function getClubSessionsTaughtCount($link, $tutor_clubid)
{
    //This counts the number of sessions TAIGHT by a ENTIRE CLUB
    $sql = "SELECT COUNT(*) FROM sep_sessions WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_clubid);
    $param_clubid = $tutor_clubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $output);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $output;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


function getClubTotalHours($pdo, $clubid)
{
    $club_hours_count = 0;

    $stmt = $pdo->prepare('SELECT total_hours FROM users WHERE club_id = ? ORDER BY total_hours DESC');
    $stmt->execute([$clubid]);
    while ($row = $stmt->fetch()) {

        $total_hoursv = $row['total_hours'];
        $club_hours_count = $club_hours_count + $total_hoursv;
    }

    return $club_hours_count;
}


function getClubStickyNote($link, $club_id)
{
    $sql = "SELECT sticky_note FROM clubs WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param);
    $param = $club_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $saved_data);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $saved_data;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


function getClubDomain($link, $clubid)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT domain FROM clubs WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_clubid);
    $param_clubid = $clubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $result);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $result;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubSchool($link, $domainORclubid)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT club_school FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $club_schoolFunc);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $club_schoolFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


function getDomainFromClubID($link, $club_id)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT domain FROM clubs WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_clubid);
    $param_clubid = $club_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $result);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $result;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getDomainFromSchoolCode($link, $school_code)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT domain FROM clubs WHERE school_code = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_code);
    $param_code = $school_code;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $result);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $result;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubFoundingDate($link, $domainORclubid)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT created_at FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $club_dateFunc);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $club_dateFunc;
        //returns UNIX time of founding
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


function getClubCreatedBy($link, $domainORclubid)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT created_by FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $result);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $result;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubIDfromCreatedBy($link, $created_by_user_id)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT club_id FROM clubs WHERE created_by = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_user_id);
    $param_user_id = $created_by_user_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $result);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $result;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubLogo($link, $domainORclubid)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT logo FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $club_logoFunc);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $club_logoFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubStatus($link, $domainORclubid)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT status FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $club_statusFunc);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $club_statusFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubState($link, $domainORclubid)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT school_state FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $club_stateFunc);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $club_stateFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClassHelpBool($link, $club_id)
{
    $sql = "SELECT class_help FROM clubs WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_clubid);
    $param_clubid = $club_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $output);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $output;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


function getClassHelpListingClubID($link, $request_id)
{
    $sql = "SELECT club_id FROM class_help_requests WHERE request_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param);
    $param = $request_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $output);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $output;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


function getClassHelpNotifySetting($link, $request_id)
{
    $sql = "SELECT notify_new_signup FROM class_help_requests WHERE request_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param);
    $param = $request_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $output);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $output;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubSpaceBool($link, $domainORclubid)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT club_space FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $output);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $output;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getParentAccountValue($pdo, $clubid)
{
    $stmt = $pdo->prepare('SELECT require_parent FROM clubs WHERE club_id = ?');
    $stmt->execute([$clubid]);
    $row = $stmt->fetch(); 
    $stmt->closeCursor();
    return $row['require_parent'];
}


function updateParentAccountValue($pdo, $clubid, $new_age_min) {
    $stmt = $pdo->prepare('UPDATE clubs SET require_parent = ? WHERE club_id = ?');
    $stmt->execute([$new_age_min, $clubid]);
    $stmt->closeCursor();
}

function getSEPsatBool($link, $domainORclubid)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT sep_sat FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $output);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $output;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getSEPactBool($link, $domainORclubid)
{
    //pass
}


function getWhiteListBool($pdo, $clubid)
{
    $stmt = $pdo->prepare('SELECT tutor_whitelist FROM clubs WHERE club_id = ?');
    $stmt->execute([$clubid]);
    $row = $stmt->fetch();
    $stmt->closeCursor();

    return $row['tutor_whitelist'];
}




function getSEPsubjectBool($link, $domainORclubid)
{
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT sep_subject FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $output);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $output;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


function checkAdminAccount($link, $domain)
{
    //ONLY INPUT IS DOMAIN
    $sql = "SELECT status FROM users WHERE domain = ? AND status = 'admin'";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_domain);
    $param_domain = $domain;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) >= 1) {
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return true;
    } else {
        //0 rows
        return false;
    }
}


function getAdminAccountID($link, $domain)
{
    //ONLY INPUT IS DOMAIN
    $sql = "SELECT id FROM users WHERE domain = ? AND status = 'admin' AND admin_type = 'HEAD'";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_domain);
    $param_domain = $domain;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) >= 1) {
        mysqli_stmt_bind_result($stmt, $output);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $output;
    } else {
        //0 rows
        return false;
    }
}


function getClubUserCount($link, $club_id)
{

    $sql = "SELECT COUNT(*) FROM users WHERE club_id = ? AND status = 'member'";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param);

    $param = $club_id;

    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $users_count);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $users_count;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}



function getSessionLength($pdo, $club_id, $type)
{

    //NOTE club-defined subject length is deprecated as it is one-on-one tutoring. 
    //Tutors and tutees agree on a length

    if ($type === "SAT") {
        $type_modifier = "SAT";
    } elseif ($type === "subject") {
        $type_modifier = "subject";
    } elseif ($type === "ACT") {
        $type_modifier = "ACT";
    } else {
        //Improper type
        return false;
    }

    $stmt = $pdo->prepare('SELECT sep_session_length_' . $type_modifier . ' FROM clubs WHERE club_id = ?');
    $stmt->execute([$club_id]);
    $row = $stmt->fetch();

    return $row['sep_session_length_' . $type_modifier];
}




function getClubSATmathMinimum($link, $club_id)
{

    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT sep_sat_math_min FROM clubs WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_clubid);
    $param_clubid = $club_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $output);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $output;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


function getClubSATrandgMinimum($link, $club_id)
{

    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT sep_sat_randg_min FROM clubs WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_clubid);
    $param_clubid = $club_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $output);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $output;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


function getSEPmultiplier($link, $club_id)
{

    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT sep_time_multiplier FROM clubs WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_clubid);
    $param_clubid = $club_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $output);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        return $output;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}




//UPDATE FUNCTIONS

function updateClubStatus($link, $newStatus, $club_id)
{

    $sql = "UPDATE clubs SET status = ? WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_status, $param_id);
    $param_status = $newStatus;
    $param_id = $club_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}



function updateSessionLength($pdo, $club_id, $newLength, $type)
{


    if ($type === "SAT") {
        $type_modifier = "SAT";
    } elseif ($type === "subject") {
        $type_modifier = "subject";
    } elseif ($type === "ACT") {
        $type_modifier = "ACT";
    } else {
        //Improper type
        return false;
    }

    $stmt = $pdo->prepare('UPDATE clubs SET sep_session_length_' . $type_modifier . ' = ? WHERE club_id = ?');
    if ($stmt->execute([intval($newLength), $club_id])) {
        return true;
    } else {
        return false;
    }
}


function updateSEPtimeMultiplier($link, $newMultiplier, $club_id)
{

    $sql = "UPDATE clubs SET sep_time_multiplier = ? WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ds", $param_multiplier, $param_cid);
    $param_multiplier = $newMultiplier;
    $param_cid = $club_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}




function updateClubNote($link, $newNote, $club_id)
{
    $sql = "UPDATE clubs SET sticky_note = ? WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_stickynote, $param_clubid);
    $param_stickynote = $newNote;
    $param_clubid = $club_id;
    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}

//Table has boolean value, which is actualy "tiny int"
function updateClubSpace($link, $bool, $club_id)
{
    $sql = "UPDATE clubs SET club_space = ? WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_bool, $param_clubid);
    $param_bool = $bool;
    $param_clubid = $club_id;
    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}



//Table has boolean value, which is actualy "tiny int"
function updateClassHelpBool($link, $bool, $club_id)
{
    $sql = "UPDATE clubs SET class_help = ? WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_bool, $param_clubid);
    $param_bool = $bool;
    $param_clubid = $club_id;
    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}





//Table has boolean value, which is actualy "tiny int"
function updateSEPsatBool($link, $bool, $club_id)
{
    $sql = "UPDATE clubs SET sep_sat = ? WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_bool, $param_clubid);
    $param_bool = $bool;
    $param_clubid = $club_id;

    //If SEP SAT is disabled, remove anyone who is enlisted and de-enlist them (tutors and tutees)
    require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/SEPsession.php");
    deEnlist($link, $club_id, "SAT");

    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}

function updateWhiteListBool($link, $bool, $club_id)
{
    $sql = "UPDATE clubs SET tutor_whitelist = ? WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_bool, $param_clubid);
    $param_bool = $bool;
    $param_clubid = $club_id;

    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}





//Table has boolean value, which is actualy "tiny int"
function updateSEPsubjectBool($link, $bool, $club_id)
{
    $sql = "UPDATE clubs SET sep_subject = ? WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_bool, $param_clubid);
    $param_bool = $bool;
    $param_clubid = $club_id;

    //If SEP SAT is disabled, remove anyone who is enlisted as SAT tutor and de-enlist them (tutors and tutees)
    require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/SEPsession.php");
    deEnlist($link, $club_id, "subjects");

    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}



//Table has boolean value, which is actualy "tiny int"
function updateSATmathMinimum($link, $newMinimum, $club_id)
{
    $sql = "UPDATE clubs SET sep_sat_math_min = ? WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_minumum, $param_clubid);
    $param_minumum = $newMinimum;
    $param_clubid = $club_id;
    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}

//Table has boolean value, which is actualy "tiny int"
function updateSATrandgMinimum($link, $newMinimum, $club_id)
{
    $sql = "UPDATE clubs SET sep_sat_randg_min = ? WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_minumum, $param_clubid);
    $param_minumum = $newMinimum;
    $param_clubid = $club_id;
    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}



function getSubjectsList($link, $club_id)
{
    $sql = "SELECT sep_subjects_list FROM clubs WHERE club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_cid);
    $param_cid = $club_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if ($result == null) {
        return array();
    } else {

        if (mysqli_stmt_num_rows($stmt) == 1) {

            $array_data = json_decode($result, true);
            return ($array_data);
        }
    }
}

function updateSubjectsList($pdo, $subjects_list_array, $club_id)
{
    $stmt = $pdo->prepare('UPDATE clubs SET sep_subjects_list = ? WHERE club_id = ?');
    $stmt->execute([$subjects_list_array, $club_id]);
    $stmt->closeCursor();
    return true;
}

function showAdminsTable($pdo, $club_id)
{ ?>
    <style>
        #adminsTable {
            border-collapse: collapse;
            /* Collapse borders */
            width: 1125px;
            /* Full-width */
            border: 1px solid #ddd;
            /* Add a grey border */
            font-size: 18px;
            /* Increase font-size */
        }

        #adminsTable th,
        #adminsTable td {
            text-align: left;
            /* Left-align text */
            padding: 12px;
            /* Add padding */
        }

        #adminsTable tr {
            /* Add a bottom border to all table rows */
            border-bottom: 1px solid #ddd;
        }

        #adminsTable tr.header,
        #adminsTable tr:hover {
            /* Add a grey background color to the table header and on hover */
            background-color: #f1f1f1;
        }


        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        tr:nth-child(even) {
            background-color: #dddddd;
        }
    </style>


    <details>
        <summary>Chart Spoiler [Your Club's Admins]</summary>
        <div>

            <table id="adminsTable">

                <tr class="header">
                    <th style="width:33%;">Name</th>
                    <th style="width:33%;">Position</th>
                    <th style="width:34%;">E-Mail</th>
                </tr>

                <?php

                $stmt = $pdo->prepare('SELECT email, name, job_title FROM users WHERE status="admin" AND club_id = ?');
                $stmt->execute([$club_id]);
                while ($row = $stmt->fetch()) {
                ?>
                    <tr style='background-color: lightgray;'>
                        <td><b><?php say($row['name']) ?></b></td>
                        <td><?php say($row['job_title']) ?></td>
                        <td><?php say($row['email']) ?></td>
                    </tr>

                <?php }

                $stmt->closeCursor();

                ?>

            </table>
        </div>
    </details>

<?php
}


function getWhitelistedUsers($pdo, $club_id)
{

    $list = array();

    $stmt = $pdo->prepare('SELECT id FROM users WHERE whitelist_access=1 AND club_id = ?');
    $stmt->execute([$club_id]);
    while ($row = $stmt->fetch()) {
        array_push($list, $row['id']);
    }

    $stmt->closeCursor();

    return $list;
}


?>