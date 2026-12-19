\# Football Field Management and IoT Monitoring System



An IoT-based football field management platform developed as an academic Final Year Project (PFE). The system combines a PHP web application, a MySQL database, and ESP32-based devices to manage football activities and monitor field conditions in real time.



\## Project Overview



The platform integrates football management features with IoT monitoring and tracking capabilities.



Two ESP32 boards collect and transmit data to the web application through Wi-Fi and HTTP requests.



\## Main Features



\### Football Management

\- Player and team management.

\- Match management and score tracking.

\- Tournament organization.

\- User registration and authentication.

\- Field reservation management.

\- Match statistics.



\### IoT Monitoring



\*\*1. Environmental Monitoring\*\*

\- DHT22 sensor for temperature and humidity measurements.

\- ESP32-based data collection.

\- Display of environmental measurements on the web application.



\*\*2. GPS Tracking\*\*

\- GPS module connected to an ESP32.

\- Collection of latitude, longitude, speed, altitude, date and time.

\- Transmission of GPS data to the PHP backend.

\- GPS data visualization through the web application.



\*\*3. Electronic Scoreboard\*\*

\- MAX7219 LED display modules.

\- Physical buttons for score control.

\- Team score updates.

\- 90-minute match timer.



\## System Architecture



```text

ESP32 #1

(DHT22 + Electronic Scoreboard)

&#x20;         |

&#x20;         | Wi-Fi / HTTP

&#x20;         |

&#x20;         v

&#x20;    PHP Web Application

&#x20;         |

&#x20;         v

&#x20;     MySQL Database

&#x20;         ^

&#x20;         |

&#x20;         | Wi-Fi / HTTP

&#x20;         |

ESP32 #2

(GPS Tracking)

```



The PHP application provides the interface for managing football activities, receiving IoT data, and displaying information stored in the database.



\## Technologies Used



| Category | Technologies |

|---|---|

| Microcontrollers | ESP32 |

| Programming | MicroPython, PHP |

| Frontend | HTML, CSS, JavaScript |

| Database | MySQL / MariaDB |

| Web Server | Apache (XAMPP) |

| Communication | Wi-Fi, HTTP |

| Sensors | DHT22, GPS module |

| Display | MAX7219 |



## Project Structure

```text
terrain-management/
├── esp32/
│   ├── gps_tracking.py
│   └── scoreboard_environment.py
├── database/
│   └── terrain_schema.sql
├── [PHP application files]
├── csspfee.css
└── README.md




\## Database



The project uses a MySQL database named `terrain`.



The database schema is available in:



`database/terrain\_schema.sql`



It contains the table definitions without the original database records.



\## Installation and Setup



1\. Install XAMPP with Apache and MySQL/MariaDB.

2\. Copy the project folder into `htdocs`.

3\. Create a database named `terrain`.

4\. Import `database/terrain\_schema.sql` using phpMyAdmin.

5\. Configure the database connection settings in the PHP application.

6\. Start Apache and MySQL.

7\. Open the application in your browser:



&#x20;  `http://localhost/terrain-management/`



8\. Configure the ESP32 devices with the appropriate Wi-Fi and server settings before using the IoT features.



\## Security Notes



\- Use your own database credentials.

\- Do not publish Wi-Fi passwords, private IP addresses, or production credentials.

\- Use a dedicated database account with appropriate permissions rather than the MySQL root account.

\- Do not upload private database backups or real user records.



\## Project Purpose



The objective of this project is to combine IoT technologies and web-based management to improve football field administration, match monitoring, and environmental data collection.



\---



\*\*Project Type:\*\* Academic Final Year Project (PFE)  

\*\*Domain:\*\* Internet of Things (IoT) / Web Development / Smart Sports Infrastructure

