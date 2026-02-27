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
<div id="page-wrapper"><h2 style="text-align:center;">
    <?php if($this->session->userdata('user_type_id')==3){
        echo $dist_name[0]->district_name;
    } else if($this->session->userdata('user_type_id')==1 || $this->session->userdata('user_type_id')==2){
        echo "KERALA STATE";
    }
    ?> </h2>
    <h3 style="text-align:center;">ACTIVITY LOG</h3> 
    <div>
        <table width="100%">
            <thead>
                <tr> 	
                    <th>Sl No</th>
                    <th>User Name</th>
                    <th>IP</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Activity Time</th>
                    <th>Activity</th>
                </tr>                
            </thead>
            <tbody>
               <?php $i = 1;                  
                if(isset($records) && count($records)>0){
                    foreach ($records as $result) { ?>
                        <tr>                    
                            <td><?php echo $i++; ?></td>
                            <td style="text-align:left;"><?php echo $result->name; ?></td>
                            <td><?php echo $result->ip; ?></td>
                            <td><?php echo ($result->session_start_to != '')?date('d-m-Y H:i:s', strtotime($result->session_start_to)):''; ?></td>
                            <td><?php echo ($result->session_end_to != '')?date('d-m-Y H:i:s', strtotime($result->session_end_to)):''; ?></td>
                            <td><?php echo date('d-m-Y H:i:s', strtotime($result->activity_time)); ?></td>
                            <?php 
                                if (substr_count($result->description, ' ') > 0) {
                                    $string_split = explode(' ',$result->description);
                                    $display_string = $string_split[0].' '.$string_split[1].' '.$string_split[2].' with  id '.$result->activity_id;
                                }else {
                                    $display_string     = $result->description;
                                }
                            ?>
                            <td><?php echo $display_string;?></td>
                        </tr>
                         <?php                     
                    }?>
                
            </tbody>
            <tfoot>                 
                    <?php
                    }else{
                    echo '<tr><td colspan="6" align="center">No record !</td></tr>';
                }?>
            </tfoot>
        </table>
    </div>
</div>