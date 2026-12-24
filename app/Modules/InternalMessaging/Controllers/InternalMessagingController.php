<?php

namespace App\Modules\InternalMessaging\Controllers;

use App\Core\Http\BaseController;
use App\Models\User;
use App\Modules\InternalMessaging\Requests\SendMessageRequest;
use App\Modules\InternalMessaging\Services\Interfaces\MessagingServiceInterface;
use Illuminate\Http\Request;

class InternalMessagingController extends BaseController
{
    protected MessagingServiceInterface $service;

    public function __construct(MessagingServiceInterface $service)
    {
        $this->service = $service;
    }

    public function inbox(Request $request)
    {
        $perPage = (int) $request->input('length', 10);
        $filters = $request->only(['search', 'status']);

        $data = $this->prepareCommonData('Inbox');
        $data['records'] = $this->service->getInbox($this->getCurrentLoginUserId(), $filters, $perPage);
        $data['filters'] = $filters;
        $data['unreadCount'] = $this->service->countUnread($this->getCurrentLoginUserId());

        return view('internalmessaging::inbox', ['data' => $data]);
    }

    public function sent(Request $request)
    {
        $perPage = (int) $request->input('length', 10);
        $filters = $request->only(['search']);

        $data = $this->prepareCommonData('Sent Messages');
        $data['records'] = $this->service->getSent($this->getCurrentLoginUserId(), $filters, $perPage);
        $data['filters'] = $filters;

        return view('internalmessaging::sent', ['data' => $data]);
    }

    public function create()
    {
        $data = $this->prepareCommonData('Compose Message');
        $data['users'] = User::select('id', 'name', 'email')->orderBy('name')->get();

        return view('internalmessaging::compose', ['data' => $data]);
    }

    public function store(SendMessageRequest $request)
    {
        try {
            $this->service->sendMessage(
                $this->getCurrentLoginUserId(),
                (int) $request->input('receiver_id'),
                $request->input('subject'),
                $request->input('body')
            );

            return $this->redirectWithSuccess('messaging.inbox', 'Message sent successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    public function show($id)
    {
        $data = $this->prepareCommonData('Message Details');
        $data['message'] = $this->service->getMessage($this->getCurrentLoginUserId(), $id);
        $data['users'] = User::select('id', 'name', 'email')->orderBy('name')->get();

        return view('internalmessaging::show', ['data' => $data]);
    }

    public function reply(Request $request, $id)
    {
        $original = $this->service->getMessage($this->getCurrentLoginUserId(), $id);
        $currentUserId = $this->getCurrentLoginUserId();

        // Reply to the other party in the conversation
        $replyTo = ((int) $original->sender_id === $currentUserId)
            ? $original->receiver_id
            : $original->sender_id;

        try {
            $this->service->sendMessage(
                $currentUserId,
                (int) $replyTo,
                'Re: ' . $original->subject,
                $request->input('body'),
                $original->id
            );

            return $this->redirectBackWithSuccess('Reply sent successfully.');
        } catch (\Exception $e) {
            return $this->redirectBackWithErrorMessage($e->getMessage());
        }
    }

    public function pollInbox()
    {
        $userId = $this->getCurrentLoginUserId();
        $messages = $this->service->getInbox($userId, [], 20);
        $unreadCount = $this->service->countUnread($userId);

        $data = [];
        foreach ($messages as $msg) {
            $data[] = [
                'id' => $msg->id,
                'sender' => $msg->sender->name ?? 'N/A',
                'subject' => $msg->subject,
                'date' => $msg->created_at->format('d M, Y H:i'),
                'is_read' => $msg->isRead(),
                'url' => route('messaging.show', $msg->id),
            ];
        }

        return response()->json([
            'status' => true,
            'unread_count' => $unreadCount,
            'messages' => $data,
        ]);
    }

    public function pollReplies($id)
    {
        $message = $this->service->getMessage($this->getCurrentLoginUserId(), $id);

        $replies = [];
        foreach ($message->replies as $reply) {
            $replies[] = [
                'id' => $reply->id,
                'sender_id' => (int) $reply->sender_id,
                'sender' => $reply->sender->name ?? 'N/A',
                'body' => $reply->body,
                'date' => $reply->created_at->format('d M, Y H:i'),
            ];
        }

        return response()->json([
            'status' => true,
            'replies' => $replies,
        ]);
    }
}
