1️⃣ Simple message log
Log::info('Lesson types loaded');

2️⃣ Single value log
Log::info('Lesson type: '.$lessonType);

3️⃣ Array / Object log (Correct way)
Log::info('Lesson types', ['data' => $lessonTypes]);

4️⃣ Debugging best method (Most used)
Log::info('Lesson types', $lessonTypes->toArray());

5️⃣ Collection inspect
Log::info('Lesson types count', [
    'count' => $lessonTypes->count()
]);


6️⃣ Single item inspect
Log::info('First lesson type', [
    'data' => $lessonTypes->first()
]);

7️⃣ Debugging deep data
Log::info('Lesson types', [
    'data' => json_encode($lessonTypes)
]);

