UPDATE STUDENTS
SET
    name = :name,
    surname = :surname,
    second_surname = :second_surname,
    group_id = :group_id
WHERE id = :id
