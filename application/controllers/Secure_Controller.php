<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Secure_Controller - Base class for all secured controllers
 * 
 * CodeIgniter Core Classes
 * @property CI_DB_query_builder $db
 * @property CI_DB_forge $dbforge
 * @property CI_Benchmark $benchmark
 * @property CI_Calendar $calendar
 * @property CI_Cart $cart
 * @property CI_Config $config
 * @property CI_Controller $controller
 * @property CI_Email $email
 * @property CI_Encrypt $encrypt
 * @property CI_Encryption $encryption
 * @property CI_Exceptions $exceptions
 * @property CI_Hooks $hooks
 * @property CI_Input $input
 * @property CI_Lang $lang
 * @property CI_Loader $load
 * @property CI_Log $log
 * @property CI_Model $model
 * @property CI_Output $output
 * @property CI_Pagination $pagination
 * @property CI_Parser $parser
 * @property CI_Profiler $profiler
 * @property CI_Router $router
 * @property CI_Security $security
 * @property CI_Session $session
 * @property CI_Table $table
 * @property CI_Trackback $trackback
 * @property CI_Typography $typography
 * @property CI_Unit_test $unit
 * @property CI_Upload $upload
 * @property CI_URI $uri
 * @property CI_User_agent $user_agent
 * @property CI_Xmlrpc $xmlrpc
 * @property CI_Xmlrpcs $xmlrpcs
 * @property CI_Zip $zip
 * @property CI_Javascript $javascript
 * @property CI_Jquery $jquery
 * @property CI_Utf8 $utf8
 * @property CI_Form_validation $form_validation
 * @property CI_FTP $ftp
 * @property CI_Image_lib $image_lib
 * @property CI_Migration $migration
 * @property CI_User_agent $agent
 * 
 * OSPOS Models
 * @property Appconfig $Appconfig
 * @property Attribute $Attribute
 * @property Cashup $Cashup
 * @property Customer $Customer
 * @property Customer_rewards $Customer_rewards
 * @property Dinner_table $Dinner_table
 * @property Employee $Employee
 * @property Expense $Expense
 * @property Expense_category $Expense_category
 * @property Giftcard $Giftcard
 * @property Inventory $Inventory
 * @property Item $Item
 * @property Item_kit $Item_kit
 * @property Item_kit_items $Item_kit_items
 * @property Item_quantity $Item_quantity
 * @property Item_taxes $Item_taxes
 * @property Module $Module
 * @property Person $Person
 * @property Receiving $Receiving
 * @property Rewards $Rewards
 * @property Sale $Sale
 * @property Stock_location $Stock_location
 * @property Supplier $Supplier
 * @property Tax $Tax
 * @property Tax_category $Tax_category
 * @property Tax_code $Tax_code
 * @property Tax_jurisdiction $Tax_jurisdiction
 * 
 * OSPOS Libraries
 * @property Barcode_lib $barcode_lib
 * @property Email_lib $email_lib
 * @property Invoice_lib $invoice_lib
 * @property Item_lib $item_lib
 * @property Mailchimp_lib $mailchimp_lib
 * @property Receiving_lib $receiving_lib
 * @property Sale_lib $sale_lib
 * @property Tax_lib $tax_lib
 * @property Token_lib $token_lib
 */
class Secure_Controller extends CI_Controller 
{
	/*
	* Controllers that are considered secure extend Secure_Controller, optionally a $module_id can
	* be set to also check if a user can access a particular module in the system.
	*/
	public function __construct($module_id = NULL, $submodule_id = NULL, $menu_group = NULL)
	{
		parent::__construct();
		
		$this->load->model('Employee');
		$model = $this->Employee;

		if(!$model->is_logged_in())
		{
			redirect('login');
		}

		$logged_in_employee_info = $model->get_logged_in_employee_info();
		if(!$model->has_module_grant($module_id, $logged_in_employee_info->person_id) || 
			(isset($submodule_id) && !$model->has_module_grant($submodule_id, $logged_in_employee_info->person_id)))
		{
			redirect('no_access/' . $module_id . '/' . $submodule_id);
		}

		// load up global data visible to all the loaded views

		$this->load->library('session');
		if($menu_group == NULL)
		{
			$menu_group = $this->session->userdata('menu_group');
		}
		else
		{
			$this->session->set_userdata('menu_group', $menu_group);
		}

		if($menu_group == 'home')
		{
			$allowed_modules = $this->Module->get_allowed_home_modules($logged_in_employee_info->person_id);
		}
		else
		{
			$allowed_modules = $this->Module->get_allowed_office_modules($logged_in_employee_info->person_id);
		}

		foreach($allowed_modules->result() as $module)
		{
			$data['allowed_modules'][] = $module;
		}

		$data['user_info'] = $logged_in_employee_info;
		$data['controller_name'] = $module_id;

		$this->load->vars($data);
	}
	
	/*
	* Internal method to do XSS clean in the derived classes
	*/
	protected function xss_clean($str, $is_image = FALSE)
	{
		// This setting is configurable in application/config/config.php.
		// Users can disable the XSS clean for performance reasons
		// (cases like intranet installation with no Internet access)
		if($this->config->item('ospos_xss_clean') == FALSE)
		{
			return $str;
		}
		else
		{
			return $this->security->xss_clean($str, $is_image);
		}
	}

	public function numeric($str)
	{
		return parse_decimals($str);
	}

	public function check_numeric()
	{
		$result = TRUE;

		foreach($this->input->get() as $str)
		{
			$result &= parse_decimals($str);
		}

		echo $result !== FALSE ? 'true' : 'false';
	}

	// this is the basic set of methods most OSPOS Controllers will implement
	public function index() { return FALSE; }
	public function search() { return FALSE; }
	public function suggest_search() { return FALSE; }
	public function view($data_item_id = -1) { return FALSE; }
	public function save($data_item_id = -1) { return FALSE; }
	public function delete() { return FALSE; }
}
?>
