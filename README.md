# Climate Measurement Management System

## Description
This web application allows users to manage climate measurements, including recording new data, consulting existing measurements, and calculating average values for temperature and rainfall across multiple stations and seasons.

## Features
- **Add Measurements**: Input new climate data for stations, including year, season, temperature (°C), and rainfall (mm).  
- **Consult Measurements**: View recorded data by station or date.  
- **Average Calculations**: Automatically calculate average temperature and rainfall for each station or season.  
- **Data Integrity**: Ensure proper formatting and valid ranges for input values.  

## Requirements
- Web server (XAMPP / WAMP / LAMP)  
- PHP 7+  
- MySQL / MariaDB  
- Web browser  

## Files
- `index.html` : Main layout of the application (header, navigation, content area)  
- `AddMeasurement.html` : Form to add new climate data  
- `ConsultMeasurement.html` : Page to view existing measurements  
- `Average.php` : Calculates and displays average values for stations  
- `Controle.js` : JavaScript validation functions  
- `styles.css` : CSS styling for layout and interface  
- `ClimateDB.sql` : Initial database structure and data  

## Screenshots

### Main Interface
![Main Page](images/1.png)

### Add Measurements
![Add Measurements](images/2.png)

### Average Climate Data
![Average Data](images/3.png)
