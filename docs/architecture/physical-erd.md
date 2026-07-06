# users
| Column       | Type         | Nullable | Key | Note                  |
| ------------ | ------------ | -------- | --- | --------------------- |
| id           | UUID         | No       | PK  | Primary Key           |
| name         | VARCHAR(100) | No       |     | User Name             |
| password     | VARCHAR(255) | No       |     | Hashed Password       |
| role         | VARCHAR(20)  | No       |     | master/admin          |
| phone        | VARCHAR(20)  | Yes      |     |                       |
| regencies_id | UUID         | Yes      | FK  | nullable untuk master |
| created_at   | TIMESTAMP    | No       |     |                       |
| updated_at   | TIMESTAMP    | No       |     |                       |
| deleted_at   | TIMESTAMP    | Yes      |     | Soft Delete           |



# regencies
| Column            | Type         | Nullable | Key | Note                  |
| ----------------- | ------------ | -------- | --- | --------------------- |
| id                | UUID         | No       | PK  | Primary Key           |
| name              | VARCHAR(100) | No       |     | Regency Name          |
| longitude         | DECIMAL(10,7)| No       |     | Regency Longitude     |
| latitude          | DECIMAL(10,7)| No       |     | Regency Latitude      |
| total_subdistrict | INT          | No       |     |                       |
| total_sar_officer | INT          | No       |     |                       |
| created_at        | TIMESTAMP    | No       |     |                       |
| updated_at        | TIMESTAMP    | No       |     |                       |
| deleted_at        | TIMESTAMP    | Yes      |     | Soft Delete           |



# parameters
| Column            | Type         | Nullable | Key | Note                        |
| ----------------- | ------------ | -------- | --- | ----------------------------|
| id                | UUID         | No       | PK  | Primary Key                 |
| name              | VARCHAR(100) | No       |     | Parameters Name             |
| total_victim      | INT          | Yes      |     |                             |
| regencies_id      | UUID         | No       | FK  | Regency.ID                  |
| reporting_year    | YEAR         | No       |     |                             |
| category          | VARCHAR(50)  | No       |     | General Victim/Baby/Student |
| victim_year_1     | INT          | Yes      |     |                             |
| victim_year_2     | INT          | Yes      |     |                             |
| victim_year_3     | INT          | Yes      |     |                             |
| victim_year_4     | INT          | Yes      |     |                             |
| victim_year_5     | INT          | Yes      |     |                             |
| created_at        | TIMESTAMP    | No       |     |                             |
| updated_at        | TIMESTAMP    | No       |     |                             |
| deleted_at        | TIMESTAMP    | Yes      |     | Soft Delete                 |