# Room Booking System — Database Structure (Doctrine ORM / Symfony)

This document describes the database structure and relationships between entities
used in the Room Booking System.  
All models are implemented using Doctrine ORM and are synchronized with the database
via Doctrine Migrations.

## Table of Contents

-   [Room Booking System — Database Structure (Doctrine ORM / Symfony)](#room-booking-system--database-structure-doctrine-orm--symfony)
    -   [Table of Contents](#table-of-contents)
    -   [System Overview](#system-overview)
    -   [Entities](#entities)
        -   [**User**](#user)
        -   [**Room**](#room)
        -   [**RoomType**](#roomtype)
        -   [**Reservation**](#reservation)
            -   [Validation](#validation)
        -   [**ReservationStatus**](#reservationstatus)
    -   [Entity Relationships](#entity-relationships)
    -   [ER Model (verbal description)](#er-model-verbal-description)

---

## System Overview

The system allows students and staff members to reserve available rooms.
Administrators can manage room types, statuses, and rooms themselves.

Core entities:

-   **User** — system user.
-   **Room** — a reservable room.
-   **RoomType** — dictionary of room categories.
-   **Reservation** — reservation made by the user.
-   **ReservationStatus** — dictionary of statuses for reservations.

---

## Entities

---

### **User**

Represents a system user who can create reservations.

| Field        | Type                    | Description                          |
| ------------ | ----------------------- | ------------------------------------ |
| id           | int, PK                 | Identifier                           |
| email        | string, nullable        | Login email                          |
| password     | string                  | Password hash                        |
| role         | string                  | User role (e.g., admin, user)        |
| name         | string                  | Full name                            |
| reservations | OneToMany → Reservation | All reservations created by the user |

---

### **Room**

Represents a room that can be reserved.

| Field       | Type                 | Description                    |
| ----------- | -------------------- | ------------------------------ |
| id          | int, PK              | Identifier                     |
| name        | string               | Room label (e.g., A103, Lab 2) |
| capacity    | integer              | Maximum number of people       |
| description | text, nullable       | Additional information         |
| type        | ManyToOne → RoomType | Type of the room               |

---

### **RoomType**

Dictionary of possible room types (e.g., laboratory, conference room).

| Field  | Type             | Description                       |
| ------ | ---------------- | --------------------------------- |
| id     | int, PK          | Identifier                        |
| type   | string           | Human-readable type name          |
| status | enum(RoomTypes)  | Enum value defining type category |
| rooms  | OneToMany → Room | Rooms that belong to this type    |

---

### **Reservation**

Represents a booking made for a specific time period.

| Field     | Type                          | Description                       |
| --------- | ----------------------------- | --------------------------------- |
| id        | int, PK                       | Identifier                        |
| startTime | datetime                      | Reservation start time            |
| endTime   | datetime                      | Reservation end time              |
| user      | ManyToOne → User              | User who made the reservation     |
| status    | ManyToOne → ReservationStatus | Current status of the reservation |

#### Validation

-   `startTime` must be earlier than `endTime`
    (validated through `Assert\Expression`).

---

### **ReservationStatus**

Dictionary of possible reservation statuses.

| Field        | Type                    | Description                        |
| ------------ | ----------------------- | ---------------------------------- |
| id           | int, PK                 | Identifier                         |
| status       | enum(Status)            | Enum value representing the status |
| reservations | OneToMany → Reservation | Reservations with this status      |

---

## Entity Relationships

| Entity A          | Relationship | Entity B          | Description                                     |
| ----------------- | ------------ | ----------------- | ----------------------------------------------- |
| User              | 1 → \*       | Reservation       | One user can create multiple reservations       |
| RoomType          | 1 → \*       | Room              | One type may describe many rooms                |
| Room              | \* → 1       | RoomType          | Each room has exactly one type                  |
| Reservation       | \* → 1       | User              | Each reservation belongs to one user            |
| Reservation       | \* → 1       | ReservationStatus | Each reservation has one status                 |
| ReservationStatus | 1 → \*       | Reservation       | One status may be assigned to many reservations |

---

## ER Model (verbal description)

User (1) ---------------------- (∞) Reservation

RoomType (1) ------------------- (∞) Room

ReservationStatus (1) ---------- (∞) Reservation

`Reservation` is the central entity linking:

-   a room (Room),
-   a user (User),
-   a status (ReservationStatus).

---

## Validation and Business Rules

-   `startTime` must be earlier than `endTime`.
-   Statuses are controlled via `ReservationStatus` dictionary.
-   RoomType specifies the category of each room.
-   Users can have any number of reservations.
-   Removing a ReservationStatus will update all related reservations (via orphanRemoval logic).
-   Doctrine ensures referential integrity between all linked entities.

---

## Purpose of this Document

This README helps developers and reviewers quickly understand:

-   how the database is structured,
-   how entities are connected,
-   how Doctrine ORM models map to the system’s business logic.

It serves as documentation for both project development and academic evaluation.
