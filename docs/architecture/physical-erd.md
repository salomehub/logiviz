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
| longitude         | VARCHAR(100) | No       |     | Regency Longitude     |
| latitude          | VARCHAR(100) | No       |     | Regency Latitude      |
| total_subdistrict | VARCHAR(20)  | No       |     |                       |
| total_sar_officer | NUMBER       | No       |     |                       |
| created_at        | TIMESTAMP    | No       |     |                       |
| updated_at        | TIMESTAMP    | No       |     |                       |
| deleted_at        | TIMESTAMP    | Yes      |     | Soft Delete           |



# parameters
| Column            | Type         | Nullable | Key | Note                        |
| ----------------- | ------------ | -------- | --- | ----------------------------|
| id                | UUID         | No       | PK  | Primary Key                 |
| name              | VARCHAR(100) | No       |     | Parameters Name             |
| total_victim      | NUMBER       | Yes      |     |                             |
| regencies_id      | UUID         | No       | FK  | Regency.ID                  |
| reporting_year    | NUMBER       | No       |     |                             |
| category          | NUMBER       | No       |     | General Victim/Baby/Student |
| victim_year_1     | NUMBER       | No       |     |                             |
| victim_year_2     | NUMBER       | No       |     |                             |
| victim_year_3     | NUMBER       | No       |     |                             |
| victim_year_4     | NUMBER       | No       |     |                             |
| victim_year_5     | NUMBER       | No       |     |                             |
| created_at        | TIMESTAMP    | No       |     |                             |
| updated_at        | TIMESTAMP    | No       |     |                             |
| deleted_at        | TIMESTAMP    | Yes      |     | Soft Delete                 |