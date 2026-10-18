@echo off
rem clean.bat - apaga os artefatos GERADOS do SDK php (exemplos + logs)
del /f /q "D:\ProjetoFalaAI\FalaAI\FalaAI_api\sdks\php\examples\*.php" 2>nul
del /f /q "D:\ProjetoFalaAI\FalaAI\FalaAI_api\sdks\php\examples\README.md" 2>nul
del /f /q "D:\ProjetoFalaAI\FalaAI\FalaAI_api\sdks\php\tests\e2e\logs\php_*.json" 2>nul
del /f /q "D:\ProjetoFalaAI\FalaAI\FalaAI_api\sdks\php\tests\e2e\logs\php_*.html" 2>nul
echo done
pause