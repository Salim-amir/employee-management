CREATE OR REPLACE FUNCTION get_employees_by_salary_range(
    min_salary NUMERIC,
    max_salary NUMERIC
)
RETURNS TABLE (
    id INT,
    full_name TEXT,
    department VARCHAR,
    "position" VARCHAR,
    salary NUMERIC
)
AS $$
BEGIN
    RETURN QUERY
    SELECT 
        e.id,
        e.first_name || ' ' || e.last_name AS full_name,
        e.department,
        e.position,
        e.salary
    FROM employees e
    WHERE e.salary BETWEEN min_salary AND max_salary
    ORDER BY e.salary DESC;
END;
$$ LANGUAGE plpgsql;


select * from get_employees_by_salary_range(5000000,8000000);



//
CREATE OR REPLACE FUNCTION get_department_summary()
RETURNS TABLE (
    department VARCHAR,
    employee_count BIGINT,  -- <== diganti jadi BIGINT
    avg_salary NUMERIC,
    total_budget NUMERIC
)
AS $$
BEGIN
    RETURN QUERY
    SELECT 
        e.department,
        COUNT(*) AS employee_count,
        ROUND(AVG(e.salary), 2) AS avg_salary,
        SUM(e.salary) AS total_budget
    FROM employees e
    GROUP BY e.department
    ORDER BY e.department;
END;
$$ LANGUAGE plpgsql;


SELECT * FROM get_department_summary();
