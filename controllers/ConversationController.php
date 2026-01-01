<?php

require_once 'utils/token.php';
require_once 'Models/Conversation.php';

class ConversationController {
	private $conversation;

	public function __construct($db) {
		$this->conversation = new Conversation($db);
	}
    
    public function getUserConversations() {
        $userData = requireAuth();
        $conversations = $this->conversation->findConversationsByUser($userData['id']);

        foreach ($conversations as &$c) {
            $c['avatar'] = $c['avatar'] ? base64_encode($c['avatar']) : null;
        }
        return $conversations;
    }
}