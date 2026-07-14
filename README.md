# 🚛 LafargeLog Web Administration Dashboard

A Laravel-based web application developed during my internship at **LafargeHolcim Meknes**.

This application is designed for administrators to monitor truck drivers in real time. It retrieves GPS locations, trip information, and driver alerts from **Firebase Realtime Database** and provides an intuitive interface for tracking driver activity.

> **Note:** This project was developed as part of an internship project and is shared for educational and portfolio purposes.

---

## 📌 Features

* 👥 Display registered drivers
* 📍 View drivers' GPS locations
* 🚨 Receive real-time alerts from the mobile application
* 🕒 Display the duration of prolonged driver stops
* 📅 View notification date and time
* 🗺️ Visualize alert locations on Google Maps
* 🔄 Synchronize data with Firebase
* 📊 Centralized administration dashboard

---

## 🏗️ System Architecture

```
Android Driver Application
            │
            │
Firebase Realtime Database
            │
            │
Laravel Web Dashboard
            │
            │
Administrator
```

The Android application continuously sends trip information, GPS coordinates, and alerts to Firebase.

The Laravel dashboard retrieves this information and allows administrators to monitor drivers and respond to abnormal situations.

---

## 🛠️ Technologies

* Laravel
* PHP
* Firebase Realtime Database
* Google Cloud Datastore
* Firebase Authentication
* Google Maps API
* Bootstrap
* JavaScript
* HTML5
* CSS3

---

## 📂 Main Modules

* Dashboard
* Driver Management
* Notifications
* GPS Tracking
* Alert Monitoring
* Firebase Integration
* Google Maps Visualization

---

## 📸 Screenshots

Screenshots will be added soon.

---

## 🚀 Installation

Clone the repository

```bash
git clone https://github.com/Ismail-Bourahou/LafargeLog-web.git
```

Install dependencies

```bash
composer install
```

Create the environment file

```bash
cp .env.example .env
```

Generate the application key

```bash
php artisan key:generate
```

Configure your environment variables inside the `.env` file.

Run the application

```bash
php artisan serve
```

---

## 🔐 Configuration

This repository **does not include**:

* Firebase service account credentials
* Google Cloud credentials
* Environment variables (`.env`)
* API keys

To run the application, create your own Firebase and Google Cloud projects and configure the required credentials.

---

## 📱 Companion Mobile Application

This web application works together with the **LafargeLog Driver Mobile Application**, which:

* Tracks drivers' GPS locations
* Records trip history
* Detects prolonged stops
* Sends alerts to Firebase

The Laravel dashboard retrieves these data in real time for administrators.

---

## 📄 License

This project is shared for educational, learning, and portfolio purposes only.
