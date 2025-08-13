<?php

namespace App\Requests\EmailHistory;

class CreateEmailHistoryRequest
{
    public static function rules(): array
    {
        return [
            'code'          => 'required|max_length[100]',
            'recipient'     => 'required|valid_email|max_length[255]',
            'cc'            => 'permit_empty|valid_emails|max_length[255]',
            'bcc'           => 'permit_empty|valid_emails|max_length[255]',
            'subject'       => 'required|max_length[255]',
            'body'          => 'required',
            'error_message' => 'permit_empty',
            'status'        => 'required|in_list[0,1]',
            'sent_at'       => 'permit_empty|valid_date',
            'resent_times'  => 'required|integer|greater_than_equal_to[0]',
            'deleted_at'    => 'permit_empty|valid_date',
            'updated_at'    => 'permit_empty|valid_date',
            'created_at'    => 'permit_empty|valid_date',
        ];
    }

    public static function messages(): array
    {
        return [
            'code.required'          => 'Code is required.',
            'code.max_length'        => 'Code cannot exceed 100 characters.',
            
            'recipient.required'     => 'Recipient is required.',
            'recipient.valid_email'  => 'Recipient must be a valid email address.',
            'recipient.max_length'   => 'Recipient cannot exceed 255 characters.',
            
            'cc.valid_emails'        => 'CC must contain valid email addresses.',
            'cc.max_length'          => 'CC cannot exceed 255 characters.',
            
            'bcc.valid_emails'       => 'BCC must contain valid email addresses.',
            'bcc.max_length'         => 'BCC cannot exceed 255 characters.',
            
            'subject.required'       => 'Subject is required.',
            'subject.max_length'     => 'Subject cannot exceed 255 characters.',
            
            'body.required'          => 'Body is required.',
            
            'error_message'          => 'Error message is optional.',
            
            'status.required'        => 'Status is required.',
            'status.in_list'         => 'Status must be 0 or 1.',
            
            'sent_at.valid_date'     => 'Sent at must be a valid date.',
            
            'resent_times.required'  => 'Resent times is required.',
            'resent_times.integer'   => 'Resent times must be an integer.',
            'resent_times.greater_than_equal_to' => 'Resent times cannot be negative.',
            
            'deleted_at.valid_date'  => 'Deleted at must be a valid date.',
            
            'updated_at.valid_date'  => 'Updated at must be a valid date.',
            
            'created_at.valid_date'  => 'Created at must be a valid date.',
        ];
    }
}