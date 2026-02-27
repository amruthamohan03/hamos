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
    <h2 style="text-align:center;text-decoration:underline;">Service Provider List</h2> 
    <div>
        <table width="100%">
            <thead>
                <tr>
                    <th>SI NO</th>
                    
                    <th width ="25%">NAME</th>
                    <th>ADDRESS</th>
                    <th>CONTACT NO</th>
                    <th>EMAIL ID</th>
                </tr>              
            </thead>
            <tbody>
                        <?php
                        $i = 0;
                        foreach ($records as $record) {
                            $i++;
                            ?>
                            <tr class="gradeA">
                                <td><?php echo $i; ?></td>
                                <td style="text-align:left;"><?php echo $record->service_provider_name; ?></td>
                                <td style="text-align:left;"><?php echo $record->address.'<br/>'.$record->district_name.'<br/>Pin: '.$record->pincode; ?></td>
                                <td><?php echo $record->contact_no; ?></td>
                                <td style="text-align:left;"><?php echo $record->email_id; ?></td>
                               
                        <?php } ?>
                    </tbody>
            <tfoot> 
            </tfoot>
        </table>
    </div>
</div>