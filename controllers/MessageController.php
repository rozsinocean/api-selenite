<?php

require_once 'utils/token.php';
require_once 'Models/Message.php';
require_once 'Models/Conversation.php';

class MessageController {
	private $message;
	private $conversation;

	public function __construct($db) {
		$this->message = new Message($db);
		$this->conversation = new Conversation($db);
	}
    
    public function getMessages($conversationId) {
        $userData = requireAuth();
    
        $messages = $this->message->findMessagesByConversation($conversationId);
        $this->conversation->updateLastRead($userData['id'], $conversationId);

        foreach ($messages as &$m) {
            $m['avatar'] = $m['avatar'] ? base64_encode($m['avatar']) : null;
            $m['image'] = $m['image'] ? base64_encode($m['image']) : null;
        }

        return $messages;
    }

    public function sendMessage($params) {
        $userData = requireAuth();
        
        list($imageData, $imageMime) = imageVerification($params['image'] ?? null, $params['mime'] ?? null, 'message image');

        $filteredData = [
            'conversation_id' => !empty($params['conversation_id']) ? filter_var($params['conversation_id'], FILTER_VALIDATE_INT) : null,
            'user_id' => $userData['id'],
            'text' => !empty($params['text']) ? strip_tags(trim($params['text'])) : null,
            'image' => $imageData,
            'mime' => $imageMime
        ];
        
        if (!$filteredData['text'] && !$imageData) {
            http_response_code(400);
            return ['error' => 'A mensagem não pode estar vazia.'];
        }

        $this->message->saveMessage($filteredData);
        return ['message' => "Message sended successfully"];
    }
}