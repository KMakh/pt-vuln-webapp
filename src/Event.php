<?php
class Event
{
    private $db;

    public function __construct()
    {
        $this->db = Db::getInstance();
    }

    public function getAllEvents($limit = null, $offset = 0)
    {
        $sql = "SELECT e.*, u.email as organizer_email FROM events e
                LEFT JOIN users u ON e.organizer_id = u.id
                ORDER BY e.date DESC";

        if ($limit !== null) {
            $sql .= " LIMIT ? OFFSET ?";
            return $this->db->fetchAll($sql, [$limit, $offset]);
        }

        return $this->db->fetchAll($sql);
    }
    // Vulnerable search function with SQL injection
    public function searchEvents($searchTerm)
    {
        // VULNERABLE CODE: Direct concatenation of user input into SQL query
        $sql = "SELECT e.*, u.email as organizer_email FROM events e
                LEFT JOIN users u ON e.organizer_id = u.id
                WHERE e.title LIKE '%" . $searchTerm . "%'
                OR e.description LIKE '%" . $searchTerm . "%'
                OR e.location LIKE '%" . $searchTerm . "%'
                ORDER BY e.date DESC";

        // For debugging - add a comment with the executed SQL query
        // (makes it easier for users to understand the vulnerability)
        if (isset($_GET['debug']) && $_GET['debug'] == 1) {
            echo '<!-- SQL Query: ' . htmlspecialchars($sql) . ' -->';
        }

        return $this->db->fetchAll($sql);
    }

    public function getEventById($id)
    {
        return $this->db->fetch(
            "SELECT e.*, u.email as organizer_email FROM events e
             LEFT JOIN users u ON e.organizer_id = u.id
             WHERE e.id = ?",
            [$id]
        );
    }

    public function createEvent($data)
    {
        $sql = "INSERT INTO events (title, description, date, price, location, organizer_id)
                VALUES (?, ?, ?, ?, ?, ?)";

        try {
            $this->db->query($sql, [
                $data['title'],
                $data['description'],
                $data['date'],
                $data['price'],
                $data['location'],
                $data['organizer_id']
            ]);

            return [
                'success' => true,
                'message' => 'Event created successfully',
                'event_id' => $this->db->lastInsertId()
            ];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error creating event: ' . $e->getMessage()];
        }
    }

    public function updateEvent($id, $data)
    {
        $sql = "UPDATE events SET
                title = ?,
                description = ?,
                date = ?,
                price = ?,
                location = ?
                WHERE id = ?";

        try {
            $this->db->query($sql, [
                $data['title'],
                $data['description'],
                $data['date'],
                $data['price'],
                $data['location'],
                $id
            ]);

            return ['success' => true, 'message' => 'Event updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error updating event: ' . $e->getMessage()];
        }
    }

    public function deleteEvent($id)
    {
        try {
            $this->db->query("DELETE FROM events WHERE id = ?", [$id]);
            return ['success' => true, 'message' => 'Event deleted successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error deleting event: ' . $e->getMessage()];
        }
    }
}
?>
