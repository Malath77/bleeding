# Internal Brain Bleeding Detection System

AI-powered web application that automatically detects **intracranial hemorrhage** from CT scans using **hybrid deep learning algorithms**, providing doctors and radiologists with fast, accurate diagnostic support.

---

## Project Overview

**Intracranial hemorrhage**—bleeding within the brain—is a medical emergency requiring immediate intervention. Traditional CT scan analysis by radiologists is time-intensive and vulnerable to human error, particularly during high-pressure emergency scenarios.

This project delivers an **AI-driven medical system** that:
- Processes brain CT images automatically
- Identifies internal bleeding presence and location  
- Enables faster clinical decision-making

Built as a **web-based platform** with integrated **hybrid deep learning** for superior detection accuracy.

---

## Objectives

- Early detection of brain hemorrhage via CT scan analysis
- Minimize emergency diagnosis time  
- Achieve superior accuracy through hybrid deep learning
- Deliver intuitive hospital web system

---

## System Actors

| Actor | Responsibilities |
|-------|------------------|
| **Admin** | User management, patient registration, system oversight |
| **Doctor** | CT scan requests, AI result review, treatment recommendations |
| **Radiologist** | CT image upload, AI analysis verification |
| **AI System** | Automated CT image analysis and hemorrhage detection |

---

## System Architecture

**Three-Layer Design**:

**1. Front-End Layer**
- Role-specific interfaces (Admin/Doctor/Radiologist)
- CT upload forms and result dashboards

**2. Back-End Layer**  
- Authentication and role-based access control
- Workflow orchestration and database operations

**3. AI Engine Layer**
- Image preprocessing pipeline
- Feature extraction and analysis
- Hybrid deep learning hemorrhage detection

---

## AI Model Details

**Model Architecture**: Hybrid Deep Learning
- **Foundation**: Convolutional Neural Networks (CNNs)
- **Transfer Learning**: Pre-trained model adaptation
- **Attention Mechanisms**: Region-of-interest focus on bleeding areas

**Technical Stack**:

TensorFlow • NumPy • Pandas • OpenCV • OS

**Performance Metrics**:
- **Accuracy**: 94%+
- **Advantage**: Rapid convergence via fine-tuning

---

## Dataset Information

**Source**: Kaggle + The Cancer Imaging Archive

- 2,500+ brain window CT images
- 2,500+ bone window CT images
- 318 hemorrhage-labeled masks
- 82 patients (30 slices/patient)
- Patient metadata CSVs

**Dataset Link**: [Kaggle CT Images](https://www.kaggle.com/datasets/vbookshelf/computed-tomography-ct-images)

> *Note: Full dataset and trained models excluded from repository (size constraints)*

---

## Technology Stack

**Front-End**  
HTML • CSS • JavaScript • Bootstrap

**Back-End**  
PHP (Laravel Framework) • MySQL Database

**AI Processing**  
Python • TensorFlow • NumPy • Pandas

---

## Database Schema

**Primary Tables**:

Admin, Doctor, Radiologist, Patient, CT Images, Diagnosis Results

**Design Principles**:
- Data integrity enforcement
- Secure role-based access  
- Scalable architecture

---

## Non-Functional Requirements

- **Accuracy**: Medical-grade detection precision
- **Performance**: Rapid emergency response capability
- **Security**: Protected medical data handling
- **Scalability**: Hospital deployment ready
- **Usability**: Clinician-optimized interfaces

---

## Implementation Challenges

- **Model Performance**: Traditional CNN/YOLO insufficient → Hybrid solution adopted
- **Environment**: Python-TensorFlow version conflicts resolved
- **User Experience**: Medical workflow iterations required
- **Data Security**: Enhanced validation implemented

---

## Future Enhancements

- Precision improvements (false positive reduction)
- Expanded medical case datasets
- Real-time processing capability
- Hospital deployment (PACS integration)
- Mobile application (Flutter)
- Advanced deep learning experimentation

---

## Project Team

**Developers**:

- **Malath Abdulghani**
- **Ghala Abdullah**
- **Aseel Fadi**

**Academic Supervisor**: Dr. Jenni Kommineni

---

## License Notice

Academic graduation project for B.Sc. Computer Science. Research and educational use authorized.
