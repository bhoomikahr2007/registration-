<?php
/**
 * Backend Storage Layer
 * Primary: SQLite via PDO (zero external DB setup required)
 * Fallback: Structured JSON file storage if pdo_sqlite is disabled
 */

require_once __DIR__ . '/config.php';

function ensure_data_dir(): void {
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }
}

function get_storage_driver(): string {
    if (extension_loaded('pdo_sqlite')) {
        return 'sqlite';
    }
    return 'json';
}

function get_pdo(): ?PDO {
    static $pdo = null;
    static $tried = false;

    if ($tried) {
        return $pdo;
    }
    $tried = true;

    if (!extension_loaded('pdo_sqlite')) {
        return null;
    }

    ensure_data_dir();

    try {
        $pdo = new PDO('sqlite:' . SQLITE_PATH);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        init_sqlite_schema($pdo);
        return $pdo;
    } catch (Throwable $e) {
        error_log('SQLite init failed, falling back to JSON: ' . $e->getMessage());
        $pdo = null;
        return null;
    }
}

function init_sqlite_schema(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS registrations (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            reg_id TEXT UNIQUE NOT NULL,
            full_name TEXT NOT NULL,
            dob TEXT NOT NULL,
            gender TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT NOT NULL,
            campus_id TEXT NOT NULL,
            campus_name TEXT NOT NULL,
            course_name TEXT NOT NULL,
            qualification TEXT NOT NULL,
            percentage REAL NOT NULL,
            guardian_name TEXT NOT NULL,
            guardian_phone TEXT NOT NULL,
            address TEXT NOT NULL,
            city TEXT NOT NULL,
            state TEXT NOT NULL,
            pincode TEXT NOT NULL,
            notes TEXT,
            submitted_at TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS inquiries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            inq_id TEXT UNIQUE NOT NULL,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT,
            campus_id TEXT,
            subject TEXT NOT NULL,
            message TEXT NOT NULL,
            submitted_at TEXT NOT NULL
        );
    ");
}

function read_json_file(string $path): array {
    ensure_data_dir();
    if (!file_exists($path)) {
        return [];
    }
    $raw = file_get_contents($path);
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function write_json_file(string $path, array $rows): bool {
    ensure_data_dir();
    $fp = fopen($path, 'c+');
    if (!$fp) {
        return false;
    }
    $ok = false;
    if (flock($fp, LOCK_EX)) {
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode(array_values($rows), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        fflush($fp);
        flock($fp, LOCK_UN);
        $ok = true;
    }
    fclose($fp);
    return $ok;
}

function generate_reg_id(): string {
    $year = date('Y');
    $rand = strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    return "HGI-{$year}-{$rand}";
}

function save_registration(array $data): array {
    $regId = generate_reg_id();
    $timestamp = date('Y-m-d H:i:s');

    $record = [
        'reg_id'         => $regId,
        'full_name'      => $data['full_name'],
        'dob'            => $data['dob'],
        'gender'         => $data['gender'],
        'email'          => $data['email'],
        'phone'          => $data['phone'],
        'campus_id'      => $data['campus_id'],
        'campus_name'    => $data['campus_name'],
        'course_name'    => $data['course_name'],
        'qualification'  => $data['qualification'],
        'percentage'     => (float)$data['percentage'],
        'guardian_name'  => $data['guardian_name'],
        'guardian_phone' => $data['guardian_phone'],
        'address'        => $data['address'],
        'city'           => $data['city'],
        'state'          => $data['state'],
        'pincode'        => $data['pincode'],
        'notes'          => $data['notes'] ?? '',
        'submitted_at'   => $timestamp,
    ];

    $pdo = get_pdo();
    if ($pdo) {
        $stmt = $pdo->prepare("
            INSERT INTO registrations (
                reg_id, full_name, dob, gender, email, phone,
                campus_id, campus_name, course_name, qualification, percentage,
                guardian_name, guardian_phone, address, city, state, pincode, notes, submitted_at
            ) VALUES (
                :reg_id, :full_name, :dob, :gender, :email, :phone,
                :campus_id, :campus_name, :course_name, :qualification, :percentage,
                :guardian_name, :guardian_phone, :address, :city, :state, :pincode, :notes, :submitted_at
            )
        ");
        $stmt->execute($record);
        $record['id'] = (int)$pdo->lastInsertId();
    } else {
        $rows = read_json_file(JSON_REG_PATH);
        $nextId = 1;
        foreach ($rows as $r) {
            if (isset($r['id']) && $r['id'] >= $nextId) {
                $nextId = $r['id'] + 1;
            }
        }
        $record['id'] = $nextId;
        $rows[] = $record;
        write_json_file(JSON_REG_PATH, $rows);
    }

    return $record;
}

function get_registration_by_ref(string $regId): ?array {
    $pdo = get_pdo();
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT * FROM registrations WHERE reg_id = :reg_id LIMIT 1");
        $stmt->execute(['reg_id' => $regId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    $rows = read_json_file(JSON_REG_PATH);
    foreach ($rows as $row) {
        if (($row['reg_id'] ?? '') === $regId) {
            return $row;
        }
    }
    return null;
}

function get_all_registrations(string $campusFilter = '', string $search = ''): array {
    $pdo = get_pdo();
    if ($pdo) {
        $sql = "SELECT * FROM registrations WHERE 1=1";
        $params = [];
        if ($campusFilter !== '' && $campusFilter !== 'all') {
            $sql .= " AND campus_id = :campus_id";
            $params['campus_id'] = $campusFilter;
        }
        if ($search !== '') {
            $sql .= " AND (reg_id LIKE :q OR full_name LIKE :q OR email LIKE :q OR phone LIKE :q OR course_name LIKE :q OR city LIKE :q)";
            $params['q'] = '%' . $search . '%';
        }
        $sql .= " ORDER BY id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    $rows = array_reverse(read_json_file(JSON_REG_PATH));
    return array_values(array_filter($rows, function ($row) use ($campusFilter, $search) {
        if ($campusFilter !== '' && $campusFilter !== 'all' && ($row['campus_id'] ?? '') !== $campusFilter) {
            return false;
        }
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $haystack = mb_strtolower(implode(' ', [
                $row['reg_id'] ?? '',
                $row['full_name'] ?? '',
                $row['email'] ?? '',
                $row['phone'] ?? '',
                $row['course_name'] ?? '',
                $row['city'] ?? '',
            ]));
            if (strpos($haystack, $needle) === false) {
                return false;
            }
        }
        return true;
    }));
}

function delete_registration(string $regId): bool {
    $pdo = get_pdo();
    if ($pdo) {
        $stmt = $pdo->prepare("DELETE FROM registrations WHERE reg_id = :reg_id");
        $stmt->execute(['reg_id' => $regId]);
        return $stmt->rowCount() > 0;
    }

    $rows = read_json_file(JSON_REG_PATH);
    $filtered = array_filter($rows, fn($r) => ($r['reg_id'] ?? '') !== $regId);
    if (count($filtered) === count($rows)) {
        return false;
    }
    return write_json_file(JSON_REG_PATH, array_values($filtered));
}

function get_registration_stats(): array {
    $all = get_all_registrations();
    $stats = [
        'total' => count($all),
        'gec'   => 0,
        'hims'  => 0,
        'gdc'   => 0,
    ];
    foreach ($all as $row) {
        $cid = $row['campus_id'] ?? '';
        if (isset($stats[$cid])) {
            $stats[$cid]++;
        }
    }
    return $stats;
}

function save_inquiry(array $data): array {
    $inqId = 'INQ-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
    $timestamp = date('Y-m-d H:i:s');

    $record = [
        'inq_id'       => $inqId,
        'name'         => $data['name'],
        'email'        => $data['email'],
        'phone'        => $data['phone'] ?? '',
        'campus_id'    => $data['campus_id'] ?? '',
        'subject'      => $data['subject'],
        'message'      => $data['message'],
        'submitted_at' => $timestamp,
    ];

    $pdo = get_pdo();
    if ($pdo) {
        $stmt = $pdo->prepare("
            INSERT INTO inquiries (inq_id, name, email, phone, campus_id, subject, message, submitted_at)
            VALUES (:inq_id, :name, :email, :phone, :campus_id, :subject, :message, :submitted_at)
        ");
        $stmt->execute($record);
        $record['id'] = (int)$pdo->lastInsertId();
    } else {
        $rows = read_json_file(JSON_INQ_PATH);
        $record['id'] = count($rows) + 1;
        $rows[] = $record;
        write_json_file(JSON_INQ_PATH, $rows);
    }

    return $record;
}
