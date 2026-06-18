<?php
// Inicjalizacja sesji: musimy ją "wznowić", aby wiedzieć, którą sesję chcemy usunąć
session_start();
// Całkowite usunięcie wszystkich zmiennych sesyjnych z serwera (właściwe wylogowanie)
session_destroy();
// Przekierowanie niezalogowanego już użytkownika na stronę główną
header('Location: index.php');
// Zatrzymanie działania skryptu, aby upewnić się, że po przekierowaniu nie wykona się żaden dodatkowy kod
exit;
?>