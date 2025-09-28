# FM360 Procurement - Demo (Laravel)

A small demo repo illustrating how I structure PHP Laravel code for handling procurement requests using clear separation of concerns and an MVC-based approach.

## Overview
This repo contains sample code derived from the FM360 project that demonstrates a consistent, testable pattern for request handling:
- Controllers handle input and orchestration only.
- Models are thin data mappers (Eloquent).
- DTOs validate, normalize and make request data immutable.
- Action classes contain the business logic and side-effects.
- Controllers wrap operations in DB transactions and return results to the caller.

## Architecture & Principles
- Single Responsibility: each class has one job (validate, persist, map, act).
- Dependency Injection for easy testing and replacement.
- Immutable DTOs to safely pass validated data across layers.
- Small action classes that perform one business operation (create, update, approve).
- Controllers limited to input → DTO → transaction → action → response.

## Key Components
- Model (App/Models/ProcurementRequest.php)
    - Represents DB state using Eloquent.
    - Keeps business logic minimal.

- Controller (App/Http/Controllers/ProcurementRequestController.php)
    - Receives HTTP requests.
    - Builds a DTO from request data (using Form Request or custom DTO factory).
    - Starts a DB transaction.
    - Calls an Action class.
    - Commits/rolls back transaction and returns a response as a resource, always a resource.

- DTO (App/DTOs/ProcurementRequestData.php)
    - Validates and normalizes input.
    - Exposes readonly properties (immutable) for downstream use.

- Actions (App/Actions/*.php)
    - Encapsulate specific operations (e.g., CreateProcurementRequest).
    - Receive DTO(s), perform work, return domain objects or results.
    - Can be composed and reused by other use-cases.

- Repositories (optional)
    - Abstract data access for complex queries or cross-model operations.

## Typical Request Flow
1. HTTP POST /procurement-requests → Controller
2. Controller validates and constructs a DTO
3. Controller begins DB transaction
4. Controller calls CreateProcurementRequestAction::handle(DTO)
5. Action creates model(s) and performs side-effects (events, notifications)
6. Action returns the created model or result
7. Controller commits transaction and returns the response


## Contained
- Controller - ProcurementRequestController.php
- DataClass (DTO) - ProcurementRequestData.php.
- Action Class - CreateProcurementRequestAction.php.
- Resource - ProcurementRequestResource.php
- Tests - Pest Feature tests - ProcurementTests.php.

## Notes
- This repo is a demonstration of structure and patterns, not a production-ready application.
- Adapt and extend patterns to fit project needs (events, policies, jobs, audits).

License: MIT