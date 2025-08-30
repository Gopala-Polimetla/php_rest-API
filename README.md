# PHP REST API

A simple PHP REST API project with a hello world example.

## Installing PHP on Windows

1. **Download PHP**
   - Visit [https://windows.php.net/download](https://windows.php.net/download)
   - Download the latest "Thread Safe" version
   - Choose the x64 version for 64-bit Windows

2. **Extract PHP**
   - Create a folder `C:\php`
   - Extract the downloaded ZIP file to `C:\php`

3. **Add PHP to System PATH**
   - Press `Win + X` and select "System"
   - Click "Advanced system settings"
   - Click "Environment Variables"
   - Under "System Variables", find and select "Path"
   - Click "Edit" and then "New"
   - Add `C:\php` to the path
   - Click "OK" to save

## Verifying PHP Installation

1. Open Command Prompt or PowerShell
2. Run the following command:

   ```cmd
   php --version
   ```

3. You should see PHP version information if installation was successful

## Running the PHP API Locally

1. **Navigate to Project Directory**
   - Open Command Prompt or PowerShell
   - Navigate to your project folder:

   ```cmd
   cd path\to\your\php_rest-API
   ```

2. **Start the Built-in PHP Server**

   ```cmd
   php -S localhost:8000
   ```

3. **Access Your API**
   - Open your web browser
   - Go to `http://localhost:8000`
   - Navigate to `http://localhost:8000/index.php` to see the hello world API

## Testing the API

You can test your API using:

- **Browser**: Navigate directly to `http://localhost:8000/index.php`
- **cURL**: Use command line tool

  ```cmd
  curl http://localhost:8000/index.php
  ```

## Common Issues and Solutions

### PHP is not recognized as an internal command

- Make sure PHP is added to your system PATH
- Restart Command Prompt after adding to PATH
- Verify installation with `php --version`

### Port already in use

- Change the port number: `php -S localhost:8080`
- Check what's using the port: `netstat -ano | findstr :8000`

### Permission errors

- Run Command Prompt as Administrator
- Check file permissions in the project directory

## Next Steps

1. Explore the `hello-php-api/index.php` file to understand the basic API structure
2. Add more endpoints as needed
3. Consider adding a database connection for data persistence
4. Implement proper error handling and validation

## Contributing

Feel free to fork this project and submit pull requests for improvements.