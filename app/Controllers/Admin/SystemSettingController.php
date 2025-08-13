<?php

namespace App\Controllers\Admin;

helper('auth');

use App\Models\SystemSettingModel;
use App\Requests\SystemSetting\CreateSystemSettingRequest;
use App\Requests\SystemSetting\UpdateSystemSettingRequest;
use App\Resources\SystemSettingResource;
use App\Services\JwtAuthService;
use CodeIgniter\RESTful\ResourceController;

class SystemSettingController extends ResourceController
{
    protected $model;
    protected $jwtService;
    protected $controllerName = 'Setting';

    public function __construct()
    {
        $this->model = new SystemSettingModel();
        $this->jwtService = new JwtAuthService();
    }

    public function index()
    {
        try {
            //Authorization
            $auth = $this->jwtService->authenticateUser();
            log_message('debug', 'Auth Response: ' . json_encode($auth));
            if (!$auth['status']) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.no_authorize')
                ], 403);
            }
            $userInfo = (array) $auth['user_info'];
            $roleId = (int) $userInfo['role_id'];
            log_message('debug', 'Role ID: ' . $roleId);
            if (!isAdmin($roleId)) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.no_authorize')
                ], 403);
            }

            // Validation
            $rules = [
                'page'   => 'permit_empty|integer|is_natural_no_zero',
                'limit'  => 'permit_empty|integer|is_natural_no_zero',
                'search' => 'permit_empty|max_length[100]',
            ];
            $messages = [
                'page.is_natural_no_zero'  => 'Page must be a positive number.',
                'limit.is_natural_no_zero' => 'Limit must be a positive number.',
                'search.max_length'        => 'Search term must not exceed 100 characters.',
            ];

            $validation = \Config\Services::validation();
            $validation->setRules($rules, $messages);
            $request = $this->request->getGet();
            if (!$validation->run($request)) {
                return $this->respond([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors' => $validation->getErrors()
                ], 422);
            }

            $page  = isset($request['page']) ? (int) $request['page'] : 1;
            $limit = isset($request['limit']) ? (int) $request['limit'] : 10;
            $search = $request['search'] ?? "";
            $status = $request['status'] ?? "";

            $offset = ($page - 1) * $limit;

            $builder = $this->model;
            if (!empty($search)) {
                $builder->groupStart()
                        ->like('meta_key', $search)
                        ->orLike('label', $search)
                        ->groupEnd();
            }

            if ($status != '' && !is_null($status)) {
                $builder->where('status', $status);
            }

            $total = $builder->countAllResults(false);
            $system_settings = $builder
                ->orderBy('created_at', 'DESC')
                ->findAll($limit, $offset);

            $resource = SystemSettingResource::collection($system_settings);
            return $this->respond([
                'status' => true,
                'data' => $resource,
                'pagination' => [
                    'total' => $total,
                    'limit' => $limit,
                    'page' => $page,
                    'pages' => ceil($total / $limit)
                ]
            ]);
        } catch (\Throwable $th) {
            $message = "SystemSettingController.index: ";
            $message .= $th->getFile() . " ";
            $message .= $th->getLine() . " ";
            $message .= $th->getMessage() . " ";
            log_message('error', $message);
            return $this->respond([
                'status' => false,
                'message' => 'An error occurred during processing. Please try again later.'
            ]);
        }
    }

    public function create()
    {
        try {
            //Authorization
            $auth = $this->jwtService->authenticateUser();
            log_message('debug', 'Auth Response: ' . json_encode($auth));
            if (!$auth['status']) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.no_authorize')
                ], 403);
            }
            $userInfo = (array) $auth['user_info'];
            $roleId = (int) $userInfo['role_id'];
            log_message('debug', 'Role ID: ' . $roleId);
            if (!isAdmin($roleId)) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.no_authorize')
                ], 403);
            }

            // Request and Validation
            $request = $this->request->getJSON(true);
            log_message('debug', 'Request Data: ' . json_encode($request));
            $rules = CreateSystemSettingRequest::rules();
            $messages = CreateSystemSettingRequest::messages();
            if (!$this->validateData($request, $rules, $messages)) {
                log_message('error', 'Validation Errors: ' . json_encode($this->validator->getErrors()));
                return $this->respond([
                    'status' => false,
                    'errors' => $this->validator->getErrors(),
                ]);
            }

            // Check if exists
            $exist = $this->model->where('meta_key', $request['meta_key'])->first();
            if ($exist) {
                return $this->respond(['status' => false, 'message' => lang('Common.error.model_existed', ['name' => $this->controllerName])]);
            }

            // Process
            $data = [
                'meta_key' => $request['meta_key'],
                'meta_value' => $request['meta_value'] ?? null,
                'label' => $request['label'],
                'field_type' => $request['field_type'] ?? null,
                'options' => $request['options'] ?? null,
                'status' => $request['status'] ?? 1, // Default status if not provided
            ];
            log_message('debug', 'Data to Insert: ' . json_encode($data));
            $insertedId = $this->model->insert($data);
            if (!$insertedId) {
                return $this->respond(['status' => false, 'message' => lang('Common.error.model_create', ['name' => $this->controllerName])], 404);
            }

            return $this->respond([
                'status' => true,
                'message' => lang('Common.success.model_create', ['name' => $this->controllerName])
            ], 201);
        } catch (\Throwable $th) {
            $message = "SystemSettingController.create: ";
            $message .= $th->getFile() . " ";
            $message .= $th->getLine() . " ";
            $message .= $th->getMessage() . " ";
            log_message('error', $message);
            return $this->respond([
                'status' => false,
                'message' => 'An error occurred during processing. Please try again later.'
            ]);
        }
    }

    public function show($id = null)
    {
        try {
            //Authorization
            $auth = $this->jwtService->authenticateUser();
            log_message('debug', 'Auth Response: ' . json_encode($auth));
            if (!$auth['status']) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.no_authorize')
                ], 403);
            }
            $userInfo = (array) $auth['user_info'];
            $roleId = (int) $userInfo['role_id'];
            log_message('debug', 'Role ID: ' . $roleId);
            if (!isAdmin($roleId)) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.no_authorize')
                ], 403);
            }

            $data = $this->model->find($id);
            if (!$data) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.not_found', ['name' => $this->controllerName])
                ], 404);
            }

            $resource = new SystemSettingResource($data);
            return $this->respond([
                'status' => true,
                'data' => $resource
            ]);
        } catch (\Throwable $th) {
            $message = "SystemSettingController.show: ";
            $message .= $th->getFile() . " ";
            $message .= $th->getLine() . " ";
            $message .= $th->getMessage() . " ";
            log_message('error', $message);
            return $this->respond([
                'status' => false,
                'message' => 'An error occurred during processing. Please try again later.'
            ]);
        }
    }

    public function update($id = null)
    {
        try {
            //Authorization
            $auth = $this->jwtService->authenticateUser();
            log_message('debug', 'Auth Response: ' . json_encode($auth));
            if (!$auth['status']) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.no_authorize')
                ], 403);
            }
            $userInfo = (array) $auth['user_info'];
            $roleId = (int) $userInfo['role_id'];
            log_message('debug', 'Role ID: ' . $roleId);
            if (!isAdmin($roleId)) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.no_authorize')
                ], 403);
            }

            $setting = $this->model->find($id);
            if (!$setting) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.not_found', ['name' => $this->controllerName])
                ], 404);
            }

            //Initial request
            $request = $this->request->getJSON(true);
            //Validation
            $rules = UpdateSystemSettingRequest::rules();
            $messages = UpdateSystemSettingRequest::messages();
            if (!$this->validateData($request, $rules, $messages)) {
                return $this->respond([
                    'status' => false,
                    'errors' => $this->validator->getErrors(),
                ]);
            }

            //Process
            $this->model->update($id, [
                'meta_key' => $request['meta_key'],
                'meta_value' => $request['meta_value'],
                'label' => $request['label'],
                'field_type' => $request['field_type'],
                'options' => $request['options'],
                'status' => $request['status']
            ]);

            return $this->respond([
                'status' => true,
                'message' => lang('Common.success.model_update', ['name' => $this->controllerName])
            ]);
        } catch (\Throwable $th) {
            $message = "SystemSettingController.update: ";
            $message .= $th->getFile() . " ";
            $message .= $th->getLine() . " ";
            $message .= $th->getMessage() . " ";
            log_message('error', $message);
            return $this->respond([
                'status' => false,
                'message' => 'An error occurred during processing. Please try again later.'
            ]);
        }
    }

    public function delete($id = null)
    {
        try {
            //Authorization
            $auth = $this->jwtService->authenticateUser();
            log_message('debug', 'Auth Response: ' . json_encode($auth));
            if (!$auth['status']) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.no_authorize')
                ], 403);
            }
            $userInfo = (array) $auth['user_info'];
            $roleId = (int) $userInfo['role_id'];
            log_message('debug', 'Role ID: ' . $roleId);
            if (!isAdmin($roleId)) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.no_authorize')
                ], 403);
            }

            $setting = $this->model->find($id);
            if (!$setting) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.not_found', ['name' => $this->controllerName])
                ], 404);
            }
            $this->model->delete($id);

            return $this->respond([
                'status' => true,
                'message' => lang('Common.success.model_delete', ['name' => $this->controllerName])
            ]);
        } catch (\Throwable $th) {
            $message = "SystemSettingController.delete failed: ";
            $message .= $th->getFile() . " ";
            $message .= $th->getLine() . " ";
            $message .= $th->getMessage() . " ";
            log_message('error', $message);
            return $this->respond([
                'status' => false,
                'message' => 'An error occurred during processing. Please try again later.'
            ]);
        }
    }
}