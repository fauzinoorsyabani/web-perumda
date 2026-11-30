Get-NetTCPConnection -State Listen | Where-Object { $_.LocalPort -in 80, 8080, 443, 3306 } | Select-Object LocalAddress, LocalPort, OwningProcess
Get-Process | Where-Object { $_.ProcessName -match 'httpd|nginx|mysqld|php' } | Select-Object Id, ProcessName, Path
