<?php

namespace App\Controllers\Admin;
helper('auth');
use App\Models\EmailHistoryModel;
use App\Requests\EmailHistory\CreateEmailHistoryRequest;
use App\Resources\EmailHistoryResource;
use App\Services\JwtAuthService;
use CodeIgniter\RESTful\ResourceController;


class EmailHistoryController extends ResourceController
{
    protected $model;
    protected $jwtService;
    protected $controllerName = 'EmailHistory';

    public function __construct()
    {
        $this->model = new EmailHistoryModel();
        $this->jwtService = new JwtAuthService();
    }

    public function index()
    {
        try {
            // Authorization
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
                    ->like('code', $search)
                    ->orLike('recipient', $search)
                    ->orLike('subject', $search)
                    ->groupEnd();
            }

            if ($status != '' && !is_null($status)) {
                $builder->where('status', $status);
            }

            $total = $builder->countAllResults(false);
            $email_histories = $builder
                ->orderBy('created_at', 'DESC')
                ->findAll($limit, $offset);

            $resource = EmailHistoryResource::collection($email_histories);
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
            $message = "EmailHistoryController.index: ";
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
            // Authorization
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

            // Initial request
            $request = $this->request->getJSON(true);
            // Validation
            $rules    = CreateEmailHistoryRequest::rules();
            $messages = CreateEmailHistoryRequest::messages();
            if (!$this->validateData($request, $rules, $messages)) {
                return $this->respond([
                    'status' => false,
                    'errors' => $this->validator->getErrors(),
                ]);
            }

            $code = $request['code'];
            $recipient = $request['recipient'];
            $cc = $request['cc'] ?? null;
            $bcc = $request['bcc'] ?? null;
            $subject = $request['subject'];
            $body = $request['body'];
            $error_message = $request['error_message'] ?? null;
            $status = $request['status'] ?? 0;
            $sent_at = $request['sent_at'] ?? null;
            $resent_times = $request['resent_times'] ?? 0;
            $deleted_at = $request['deleted_at'] ?? null;
            $updated_at = $request['updated_at'] ?? null;
            $created_at = $request['created_at'] ?? null;

            // Process
            $exist = $this->model->where('code', $code)->first();
            if ($exist) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.model_existed', ['name' => $this->controllerName]),
                ]);
            }

            $insertedId = $this->model->insert([
                'code' => $code,
                'recipient' => $recipient,
                'cc' => $cc,
                'bcc' => $bcc,
                'subject' => $subject,
                'body' => $body,
                'error_message' => $error_message,
                'status' => (int)$status,
                'sent_at' => $sent_at,
                'resent_times' => (int)$resent_times,
                'deleted_at' => $deleted_at,
                'updated_at' => $updated_at,
                'created_at' => $created_at,
            ]);
            if (!$insertedId) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.model_create', ['name' => $this->controllerName])
                ], 404);
            }

            return $this->respond([
                'status' => true,
                'message' => lang('Common.success.model_create', ['name' => $this->controllerName])
            ], 201);
        } catch (\Throwable $th) {
            $message = "EmailHistoryController.create: ";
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
            // Authorization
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

            $resource = new EmailHistoryResource($data);
            return $this->respond([
                'status' => true,
                'data' => $resource,
            ]);
        } catch (\Throwable $th) {
            $message = "EmailHistoryController.show: ";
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
            // Authorization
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

            $emailHistory = $this->model->find($id);
            if (!$emailHistory) {
                return $this->respond([
                    'status' => false,
                    'message' => lang('Common.error.not_found', ['name' => $this->controllerName])
                ], 404);
            }

            // Initial request
            $request = $this->request->getJSON(true);
            // Validation
            $rules    = CreateEmailHistoryRequest::rules();
            $messages = CreateEmailHistoryRequest::messages();
            if (!$this->validateData($request, $rules, $messages)) {
                return $this->respond([
                    'status' => false,
                    'errors' => $this->validator->getErrors(),
                ]);
            }

            // Process
            $this->model->update($id, [
                'code' => $request['code'],
                'recipient' => $request['recipient'],
                'cc' => $request['cc'],
                'bcc' => $request['bcc'],
                'subject' => $request['subject'],
                'body' => $request['body'],
                'error_message' => $request['error_message'],
                'status' => (int)$request['status'],
                'sent_at' => $request['sent_at'],
                'resent_times' => (int)$request['resent_times'],
                'deleted_at' => $request['deleted_at'],
                'updated_at' => $request['updated_at'],
                'created_at' => $request['created_at'],
            ]);

            return $this->respond([
                'status' => true,
                'message' => lang('Common.success.model_update', ['name' => $this->controllerName])
            ]);
        } catch (\Throwable $th) {
            $message = "EmailHistoryController.update: ";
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
            // Authorization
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

            $emailHistory = $this->model->find($id);
            if (!$emailHistory) {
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
            $message = "EmailHistoryController.delete: ";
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