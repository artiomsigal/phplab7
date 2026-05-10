<form method="POST" style="max-width: 400px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); background-color: #f9f9f9;">
        <h2 style="text-align: center; color: #333;">Добавить тренировку</h2>
        <label style="display: block; margin-bottom: 8px; color: #555;">Название тренировки:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? '') ?>" placeholder="Тренировка" minlength="3"  style="width: 95%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
        
        <?php if ($error_title): ?>
        <p style="color:red;"><?php echo $error_title; ?></p>
    <?php endif; ?>
        
        <label style="display: block; margin-bottom: 8px; color: #555;">Описание тренировки:</label>
        <textarea name="description" placeholder="Описание.." maxlength="50" rows="4"  style="width: 95%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;"><?php echo htmlspecialchars($_POST['description'] ?? '') ?> </textarea>
        
        <?php if ($error_description): ?>
        <p style="color:red;"><?php echo $error_description; ?></p>
    <?php endif; ?>
        
        <label style="display: block; margin-bottom: 8px; color: #555;">Дата тренировки:</label>
        <input type="date" name="workout_date" value="<?php echo htmlspecialchars($_POST['workout_date'] ?? '') ?>" style="width: 95%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
        
        <?php if ($error_workout_date): ?>
        <p style="color:red;"><?php echo $error_workout_date; ?></p>
    <?php endif; ?>
        
        <label style="display: block; margin-bottom: 8px; color: #555;">Длительность (мин):</label>
        <input type="number" name="duration" value="<?php echo htmlspecialchars($_POST['duration'] ?? '') ?>" placeholder="Минуты" min="1"  style="width: 95%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
        
        <?php if ($error_duration): ?>
        <p style="color:red;"><?php echo $error_duration; ?></p>
    <?php endif; ?>

        <label style="display: block; margin-bottom: 8px; color: #555;">Интенсивность:</label>
        <select name="intensity" required style="width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
            <option value="Низкая" <?php if (($_POST['intensity'] ?? '') == 'Низкая') echo 'selected'; ?>>Низкая</option>
            <option value="Средняя" <?php if (($_POST['intensity'] ?? '') == 'Средняя') echo 'selected'; ?>>Средняя</option>
            <option value="Высокая" <?php if (($_POST['intensity'] ?? '') == 'Высокая') echo 'selected'; ?>>Высокая</option>
        </select>

        <label style="display: block; margin-bottom: 8px; color: #555;">Место тренировки</label>
        <div style="margin-bottom: 16px;">
            <input type="checkbox" name="place[]" value="Поле" <?php if (isset($_POST['place']) && in_array('Поле', $_POST['place'])) echo 'checked'; ?>> Поле 
            <input type="checkbox" name="place[]" value="Спортзал" <?php if (isset($_POST['place']) && in_array('Спортзал', $_POST['place'])) echo 'checked'; ?>> Спортзал
        </div>

        <label style="display: block; margin-bottom: 8px; color: #555;">Тип тренировки:</label>
        <div style="margin-bottom: 16px;">
            <input type="radio" name="type" value="Кардио" required <?php if (($_POST['type'] ?? '') == 'Кардио') echo 'checked'; ?>> Кардио 
            <input type="radio" name="type" value="Силовая" <?php if (($_POST['type'] ?? '') == 'Силовая') echo 'checked'; ?>> Силовая
            <input type="radio" name="type" value="Растяжка" <?php if (($_POST['type'] ?? '') == 'Растяжка') echo 'checked'; ?>> Растяжка
        </div>
        
        <button type="submit" style="width: 100%; font-size: 16px; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">Отправить</button>

        <?php if (isset($_GET['success'])): ?>
    <p style="color: green;">Данные успешно сохранены!</p>
<?php endif; ?>

    </form>