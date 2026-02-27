<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

$route['default_controller']        = "Index/login";
$route['404_override']              = '';


$route['help']                      = "Index/help";

$route['check-login']               = "Index/check_login";
$route['home']                      = "home/Dashboard";
$route['kelsa-home']                = "kelsa/KelsaDashboard";
$route['home/service-provider']     = "home/ServiceProvider";
$route['home/service-provider/pdf'] = "home/ServiceProvider/printPdf";
$route['home/item']                 = "home/Item";
$route['home/order']                = "home/Order";
$route['home/district']             = "home/District";
$route['home/court-complex']        = "home/CourtComplex";
$route['home/court']                = "home/Court";
$route['home/user-type']            = "home/UserType";
$route['home/users']                = "home/Users";
$route['home/item-movement']        = "home/MoveItem";
$route['home/category']             = "home/Category";
$route['home/make']                 = "home/Make";
$route['home/model']                = "home/ModelItem";
$route['home/scheme']               = "home/Scheme";
$route['home/maintenance-type']     = "home/MaintenanceType";
$route['home/designation']          = "home/Designation";
$route['home/staff']                = "home/Staff";
$route['home/manage-complaint']     = "home/ManageComplaint";
$route['home/profile']              = "home/Profile";
$route['home/message']              = "home/Message";
$route['home/message-inbox']        = "home/MessageInbox";
$route['home/message-view/(:any)/(:any)']  = "home/MessageView/index/$1/$2";
$route['home/taluka']               = "home/Taluka";
$route['home/kelsa']                = "home/KELSA";
$route['home/head-account']         = "home/HeadAccount";
$route['home/device-info']			= "home/SplitUp/searchIndividualData";


$route['store/order']              	= "store/Order";
$route['store/distribution']        = "store/StoreEntry";


                //KELSA//

//$route['home/manage-users']         = "home/Users/districtUsers";
$route['home/kelsa/hardware-entry']       = "kelsa/KelsaEntry";
$route['home/kelsa/amc-entry']            = "kelsa/KelsaEntry/amcEntry";
$route['home/kelsa/hardware-entry/new']   = "kelsa/KelsaEntry/editMode";
$route['home/kelsa/complaint']            = "kelsa/Complaint";
$route['home/kelsa/obsolete']             = "kelsa/Obsolete";
$route['home/kelsa/legacy-distribution']  = "kelsa/LegacyDistribution";


$route['kelsa/reports/distribution/(:any)']  = "kelsa/reports/DistributionReport/distributionInfo/$1";


                //Lower Court Routes//

$route['home/manage-users']         = "home/Users/districtUsers";
$route['home/hardware-entry']       = "lowercourt/CourtEntry";
$route['home/amc-entry']            = "lowercourt/CourtEntry/amcEntry";
$route['home/hardware-entry/new']   = "lowercourt/CourtEntry/editMode";
$route['home/complaint']            = "lowercourt/Complaint";
$route['home/obsolete']             = "lowercourt/Obsolete";
$route['home/legacy-distribution']  = "lowercourt/LegacyDistribution";

$route['home/district-order']       = "lowercourt/Order";


                //Reports Routes//

$route['reports/court/(:any)']         = "reports/MasterReports/courtInfo/$1";
$route['reports/complex/(:any)']       = "reports/MasterReports/complexInfo/$1";
$route['reports/kelsa/(:any)']         = "reports/MasterReports/kelsaInfo/$1";
$route['reports/user/(:any)']          = "reports/MasterReports/userInfo/$1";
$route['reports/order/(:any)']         = "reports/StateReports/orderInfo/$1";
$route['reports/statewise-item']       = "reports/StateReports/itemCountInfo";
$route['reports/statewise-log']        = "reports/StateReports/activityLog";
$route['reports/distribution/(:any)']  = "reports/DistributionReport/distributionInfo/$1";
$route['reports/distribution-status/(:any)']  = "reports/DistributionReport/distributionStatus/$1";
$route['reports/view-order/(:any)']    = "reports/StateReports/viewOrder/$1";
$route['reports/expired-item']         = "reports/DistributionReport/expiredInfo";
$route['reports/staff/(:any)']         = "reports/StateReports/staffInfo/$1";
$route['reports/complaint/(:any)']     = "reports/ComplaintReport/complaintInfo/$1";
$route['reports/item-movement/(:any)'] = "reports/ItemMovementReport/movementInfo/$1";

				//Search Route//

$route['search']               = "search/SearchData";

                                //Splitup Route//

$route['home/splitup/(:any)']                       = "home/SplitUp/index/$1";
$route['home/splitup/details/(:any)/(:any)']        = "home/SplitUp/splitUpDetails/$1/$2";
$route['home/splitup-donut/(:any)']                 = "home/SplitUp/donetData/$1";
$route['home/item-description/(:any)/(:any)']       = "home/SplitUp/individualData/$1/$2";
$route['home/complaint-description/(:any)/(:any)']  = "home/SplitUp/individualComplaint/$1/$2";


//KeLSA Splitup Route//

$route['lsa/splitup/(:any)']                       = "kelsa/SplitUp/index/$1";
$route['lsa/splitup/details/(:any)/(:any)']        = "kelsa/SplitUp/splitUpDetails/$1/$2";
$route['lsa/splitup-donut/(:any)']                 = "kelsa/SplitUp/donetData/$1";
$route['lsa/item-description/(:any)/(:any)']       = "kelsa/SplitUp/individualData/$1/$2";
$route['lsa/complaint-description/(:any)/(:any)']  = "kelsa/SplitUp/individualComplaint/$1/$2";


                //Logout Route//

$route['logout']               = "Index/logout";

$route['translate_uri_dashes']  = FALSE;