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
<div id="page-wrapper">
    <h2 style="text-align:center;">KERALA STATE</h2> 
    <h3 style="text-align:center;"><?php echo $main_heading; ?></h3> 
    <div>
        <table width="100%">
            <thead>
                <tr> 	
                    <th>Sl No</th>
                    <th>User Type</th>
                    <th>Display Name</th>
                    <th>Username</th>
                    <th>District</th>
                </tr>                
            </thead>
            <tbody>
               <?php $i = 1;                    
                if(isset($records) && count($records)>0){
                    foreach ($records as $result) { ?>
                        <tr>                    
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $result->user_type_name; ?></td>
                            <td><?php echo $result->name; ?></td>
                            <td><?php echo $result->username; ?></td>
                            <td><?php echo $result->district_name; ?></td>
                        </tr>
                         <?php                     
                    }?>
                
            </tbody>
            <tfoot>                 
                    <?php
                    }else{
                    echo '<tr><td colspan="4" align="center">No record !</td></tr>';
                }?>
            </tfoot>
        </table>
    </div>
</div>