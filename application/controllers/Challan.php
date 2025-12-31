<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);

class Challan extends BaseController {
    public function __construct() {
        parent::__construct();

		
        $this->load->model('Challan_Model');
        //$this->isLoggedIn();   
        $this->load->helper(array('form', 'url'));
    }

    public function get_challan_by_year()
    {

        $year = $this->input->post('year');
        //$year = 2025;

        $challans = $this->Challan_Model->get_challans_by_year($year);
        //echo json_encode($data['challans']); exit;

        $table = '<table class="table table-bordered table-striped" id="challan_list_table">
            <thead>
            <tr>
                <th>#</th>
                <!--<th>Challan ID</th>-->
                <th>Date</th>
                <th>Total Parts</th>
                <th>Total Value</th>
            </tr>
            </thead>
            <tbody>';
            if(!empty($challans)) { 
                $i=1; 
                foreach($challans as $row){                
                    $table .= '<tr>
                        <td>'.$i++.'</td>
                        <!--<td>'.$row->challan_id.'</td>-->
                        <td>'.date('d-m-Y', strtotime($row->createdDtm)).'</td>
                        <td>'.$row->total_parts.'</td>
                        <td>'.$row->total_value.'</td>
                    </tr>';
                }
            } else { 
                $table .='<tr>
                    <td colspan="5" class="text-center">No records found</td>
                </tr>';
                
                $table .='</tbody>
                </table>';
             
            }    
        echo $table; exit;
    }

    public function get_challan_month_wise()
    {
        $year = $this->input->post('year');

        $months = $this->Challan_Model->get_challan_month_summary($year);

        $table = '<table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Total Challans</th>
                    <th>Total Parts</th>
                    <th>Total Value</th>
                </tr>
            </thead>
            <tbody>';

        if (!empty($months)) {
            foreach ($months as $row) {
                $table .= '<tr>
                    <td class="openChallanMonth"
                            style="cursor:pointer; color:#fff;"
                            data-month="'.$row->month.'">'.date("F", mktime(0, 0, 0, $row->month, 1)).'</td>
                    <td class="openChallanMonth"
                            style="cursor:pointer; color:#fff;"
                            data-month="'.$row->month.'">'.$row->total_challans.'</td>
                    <td class="openChallanMonth"
                            style="cursor:pointer; color:#fff;"
                            data-month="'.$row->month.'">'.$row->total_parts.'</td>
                    <td>'.moneyFormatIndia($row->total_value).'</td>
                </tr>';
            }
        } else {
            $table .= '<tr><td colspan="4" class="text-center">No records found</td></tr>';
        }

        $table .= '</tbody></table>';

        echo $table;
        exit;
    }

    public function get_challan_details_by_month()
    {
        $year  = $this->input->post('year');
        $month = $this->input->post('month');

        $challans = $this->Challan_Model->get_challans_by_year_month($year, $month);

        $table = '<table class="table table-bordered table-striped" id="challan_list_table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Total Parts</th>
                    <th>Total Value</th>
                </tr>
            </thead>
            <tbody>';

        if (!empty($challans)) {
            $i = 1;
            foreach ($challans as $row) {
                $table .= '<tr>
                    <td>'.$i++.'</td>
                    <td>'.date('d-m-Y', strtotime($row->createdDtm)).'</td>
                    <td>'.$row->total_parts.'</td>
                    <td>'.moneyFormatIndia($row->total_value).'</td>
                </tr>';
            }
        } else {
            $table .= '<tr><td colspan="4" class="text-center">No records found</td></tr>';
        }

        $table .= '</tbody></table>';

        echo $table;
        exit;
    }


}
