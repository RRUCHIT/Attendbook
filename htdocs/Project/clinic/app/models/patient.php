<?php
class Patient extends Model {
    public function all() {
        $stmt = $this->db->query("SELECT p.*, u.name as user_name, u.email as user_email FROM patients p JOIN users u ON p.user_id = u.id ORDER BY p.id DESC");
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM patients WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function findByUserId($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM patients WHERE user_id = :user_id LIMIT 1");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO patients (user_id, full_name, phone, gender, dob, address, medical_history) 
                                   VALUES (:user_id, :full_name, :phone, :gender, :dob, :address, :medical_history)");
        return $stmt->execute([
            'user_id' => $data['user_id'] ?? null,
            'full_name' => $data['full_name'],
            'phone' => $data['phone'] ?? null,
            'gender' => $data['gender'] ?? 'other',
            'dob' => $data['dob'] ?? null,
            'address' => $data['address'] ?? null,
            'medical_history' => $data['medical_history'] ?? null
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE patients SET full_name=:full_name,dob=:dob,phone=:phone,address=:address,gender=:gender,medical_history=:medical_history WHERE id = :id");
        return $stmt->execute([
            'full_name' => $data['full_name'],
            'dob' => $data['dob'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'gender' => $data['gender'],
            'medical_history' => $data['medical_history'],
            'id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM patients WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function forDoctor($doctor_id) {
        $stmt = $this->db->prepare("SELECT DISTINCT p.*, u.name as user_name, u.email as user_email FROM patients p JOIN appointments a ON p.id = a.patient_id JOIN users u ON p.user_id = u.id WHERE a.doctor_id = :doctor_id ORDER BY p.full_name ASC");
        $stmt->execute(['doctor_id' => $doctor_id]);
        return $stmt->fetchAll();
    }
}
