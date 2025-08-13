db = $db;
        $this->auth = $auth;
    }
    
    public function handleRequest() {
        try {
            $method = $_SERVER['REQUEST_METHOD'];
            $action = $_GET['action'] ?? '';
            
            // Require authentication for most actions
            if (!in_array($action, ['login', 'register'])) {
                if (!$this->auth->isLoggedIn()) {
                    return $this->jsonResponse(['error' => 'Authentication required'], 401);
                }
            }
            
            switch ($action) {
                case 'login':
                    return $this->handleLogin();
                case 'register':
                    return $this->handleRegister();
                case 'logout':
                    return $this->handleLogout();
                case 'tasks':
                    return $this->handleTasks($method);
                case 'projects':
                    return $this->handleProjects($method);
                case 'teams':
                    return $this->handleTeams($method);
                case 'meetings':
                    return $this->handleMeetings($method);
                case 'risks':
                    return $this->handleRisks($method);
                default:
                    return $this->jsonResponse(['error' => 'Invalid action'], 400);
            }
        } catch (Exception $e) {
            error_log("API Error: " . $e->getMessage());
            return $this->jsonResponse(['error' => 'Internal server error'], 500);
        }
    }
    
    private function handleTasks($method) {
        switch ($method) {
            case 'GET':
                return $this->getTasks();
            case 'POST':
                return $this->createTask();
            case 'PUT':
                return $this->updateTask();
            case 'DELETE':
                return $this->deleteTask();
        }
    }
    
    private function getTasks() {
        $projectId = $_GET['project_id'] ?? null;
        $sql = "SELECT t.*, u1.username as assigned_name, u2.username as creator_name, 
                       kc.name as column_name, p.name as project_name
                FROM tasks t
                LEFT JOIN users u1 ON t.assigned_to = u1.id
                LEFT JOIN users u2 ON t.created_by = u2.id
                LEFT JOIN kanban_columns kc ON t.column_id = kc.id
                LEFT JOIN projects p ON t.project_id = p.id
                WHERE 1=1";
        
        $params = [];
        if ($projectId) {
            $sql .= " AND t.project_id = ?";
            $params[] = $projectId;
        }
        
        $sql .= " ORDER BY t.position, t.created_at";
        
        $stmt = $this->db->query($sql, $params);
        $tasks = $stmt->fetchAll();
        
        return $this->jsonResponse(['tasks' => $tasks]);
    }
    
    private function createTask() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['title']) || !isset($data['project_id'])) {
            return $this->jsonResponse(['error' => 'Title and project_id are required'], 400);
        }
        
        $stmt = $this->db->query(
            "INSERT INTO tasks (title, description, project_id, assigned_to, created_by, 
                               priority, task_type, due_date, estimated_hours) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['title'],
                $data['description'] ?? null,
                $data['project_id'],
                $data['assigned_to'] ?? null,
                $_SESSION['user_id'],
                $data['priority'] ?? 'medium',
                $data['task_type'] ?? 'task',
                $data['due_date'] ?? null,
                $data['estimated_hours'] ?? null
            ]
        );
        
        $taskId = $this->db->lastInsertId();
        
        return $this->jsonResponse([
            'success' => true, 
            'task_id' => $taskId, 
            'message' => 'Task created successfully'
        ]);
    }
    
    private function updateTask() {
        $data = json_decode(file_get_contents('php://input'), true);
        $taskId = $_GET['id'] ?? null;
        
        if (!$taskId) {
            return $this->jsonResponse(['error' => 'Task ID required'], 400);
        }
        
        $updateFields = [];
        $params = [];
        
        foreach (['title', 'description', 'assigned_to', 'priority', 'status', 'column_id', 
                  'progress_percentage', 'actual_hours'] as $field) {
            if (isset($data[$field])) {
                $updateFields[] = "$field = ?";
                $params[] = $data[$field];
            }
        }
        
        if (empty($updateFields)) {
            return $this->jsonResponse(['error' => 'No fields to update'], 400);
        }
        
        $params[] = $taskId;
        $sql = "UPDATE tasks SET " . implode(', ', $updateFields) . " WHERE id = ?";
        
        $this->db->query($sql, $params);
        
        return $this->jsonResponse(['success' => true, 'message' => 'Task updated successfully']);
    }
    
    private function jsonResponse($data, $status = 200) {
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
}

// Handle the request
$handler = new ApiHandler();
$handler->handleRequest();
?>