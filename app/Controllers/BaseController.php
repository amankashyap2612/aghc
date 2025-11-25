<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Models\CurdModel;
use App\Helpers\Arithmetic_Helper;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var array
     */
    protected $helpers = ['form','url','MY','Sendmail','mailtemp','captcha'];
	public $db;
	public $db_code;
	public $session;
	public $uri;

    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);
		$this->uri = service('uri');
        // Preload any models, libraries, etc, here.
		$this->db = \Config\Database::connect();
        $this->curd_model = new CurdModel;
        $this->request = \Config\Services::request();
		$this->session = \Config\Services::session();
        $this->validation = \Config\Services::validation();
        $this->encrypter = \Config\Services::encrypter();
        register_ci_instance($this);
        
		if (!$this->session->get('visitor')) {
            // Set 'visitor' session variable
            $this->session->set('visitor', true);

            // Prepare data for insertion
            $visitorData = [
                'visiting_time' => date('Y-m-d H:i:s'),
                'ip_address'   => $this->request->getIPAddress(),
                'system_info'  => json_encode([
                    'browser'      => $this->request->getUserAgent()->getBrowser(),
                    'browser_ver'  => $this->request->getUserAgent()->getVersion(),
                    'platform'     => $this->request->getUserAgent()->getPlatform(),
                ]),
            ];

            // Insert data into the 'visitor' table using the model
            $this->curd_model->insert('visitor', $visitorData);
        }
    }
}
