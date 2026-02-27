<!-- main content start-->
<style>
    table, th, td ,tr{
    border: 1px solid black ;
    border-collapse: collapse;    
    }    
    td{
        text-align:center;
    }
    body table{ font-size: 12px !important;}


</style>
<title>Complaint Lodging Report</title>
<div id="page-wrapper">
    <h2 style="text-align:center;">KERALA STATE</h2> 
    <h3 style="text-align:center;">COMPLAINT LODGING REPORT</h3>  
    <div>
        <table width="100%">
            <thead>
                <tr> 	
                    <th>Sl No</th>
                    <th style="text-align: left;">Item Name</th>
                    <th>Location</th>
                    <th>Service Provider</th>
                    <th>Item Description</th>
                    <th>Complaint</th> 
                    <th>Date of Registration</th>
                    <th>Down time ends</th>
                    <th>Status</th>
                </tr>                
            </thead>
            <tbody>
                <?php $i = 1;          
                    if(isset($records) && count($records)>0){
                    foreach ($records as $result) {
                        $dd       = date('Y-m-d H:i:s', strtotime($result->down_end_time));
                        $now      = new DateTime();
                        $get_date = new DateTime($dd);
                        $interval = $get_date->diff($now);
                        $color    = '#ffffff';
                        if($result->status=='1'){
                            $color = '#bcbbb7';
                        }
                        $location  =  '';
                        if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
                            $location  =  $result->court_name.'<br/>'.$result->complex_name.'<br/>'.$result->district_name;
                        } else if($this->session->userdata('user_type_id')== 3){
                            $location  =  $result->court_name.'<br/>'.$result->complex_name;
                        } else {
                            $location  = '';
                        }
                ?>
                <tr style="background-color: <?php echo $color; ?>">                    
                    <td><?php echo $i++; ?></td>
                    <td  style="text-align: left;"><?php echo $result->item_name; ?></td>
                    <td><?php echo $location; ?></td>
                    <td><?php echo $result->service_provider_name; ?></td>
                    <td><?php echo $result->serial_no.'<br/>'.$result->make_name.'<br/>'.$result->model_name; ?></td>
                    <td><?php echo $result->complaint; ?></td>
                    <td><?php echo convertDate($result->date_registration); ?></td>
                    <td><?php echo ($now < $get_date)?($interval->format('%a')." Days ".$interval->format('%h')." Hours ".$interval->format('%i')." Minutes"):'Down Time Ended'; ?></td>
                    <td><?php echo ($result->status = 0)?'Rectified':'Pending'; ?></td>
                </tr>
                 <?php                     
            }?>
                
            </tbody>
            <tfoot>                 
                    <?php
                    } else {
                    echo '<tr><td colspan="9" align="center">No record !</td></tr>';
                }?>
            </tfoot>
        </table>
    </div>
</div>
<?php 
function convertDate($date) {
     $dt     = explode('-', $date);
     $datte  = $dt[2] . '-' . $dt[1] . '-' . $dt[0];
     return $datte;
}
?>