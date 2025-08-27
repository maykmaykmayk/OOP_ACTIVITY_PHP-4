CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    course VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'late') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

INSERT INTO students (name, email, phone, course) VALUES
('John Doe', 'john.doe@email.com', '123-456-7890', 'Computer Science'),
('Jane Smith', 'jane.smith@email.com', '123-456-7891', 'Mathematics'),
('Mike Johnson', 'mike.johnson@email.com', '123-456-7892', 'Physics');

INSERT INTO attendance (student_id, date, status) VALUES
(1, '2024-01-15', 'present'),
(2, '2024-01-15', 'present'),
(3, '2024-01-15', 'late'),
(1, '2024-01-16', 'present'),
(2, '2024-01-16', 'absent'),
(3, '2024-01-16', 'present');