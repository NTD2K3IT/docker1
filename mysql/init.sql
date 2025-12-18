CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(20),
    full_name VARCHAR(100),
    class VARCHAR(50)
);

INSERT INTO students VALUES
(1, 'SV001', 'Nguyễn Văn A', 'CNTT1'),
(2, 'SV002', 'Trần Thị B', 'CNTT2');
