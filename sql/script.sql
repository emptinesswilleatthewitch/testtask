BEGIN;
DELETE FROM academic_groups WHERE NOT EXISTS (
    SELECT * FROM students WHERE students.group_id = academic_groups.id
);
COMMIT;
