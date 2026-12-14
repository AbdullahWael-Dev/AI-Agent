# AI Agent Backend with Laravel

A Laravel-based AI Agent backend built to explore how LLMs interact with backend systems through tool calling, agent loops, skills, and conversation memory.

The project focuses on understanding the backend architecture behind AI agents and how to build a structured workflow around an LLM.

## Overview

The agent can understand user requests, select appropriate tools, execute them through the backend, and use the returned results to generate responses.

Instead of handling everything in a single request, the agent follows a loop that allows it to perform multiple tool calls when needed.

## Features

- **Function Calling:** Allows the LLM to select the appropriate tool based on the user's request.
- **Agent Loop:** Processes tool calls, executes them, returns results to the LLM, and continues until a final response is generated.
- **Iteration Limit:** Prevents the agent from running indefinitely.
- **Tool Registry:** A centralized system for registering and executing available tools.
- **Skills Registry:** Organizes task-specific instructions and capabilities.
- **Markdown Instructions:** Separates the agent's core instructions from application logic.
- **Conversation Memory:** Stores recent conversation history using Laravel Cache.

## Architecture

The agent follows a simple workflow:

1. Receive a user message.
2. Send the message and available tools to the LLM.
3. Check whether the LLM requests a tool.
4. Execute the selected tool through the Tool Registry.
5. Send the tool result back to the LLM.
6. Repeat the process if another tool call is needed.
7. Return the final response to the user.

## Example Use Case

The project includes a custom ticket-related tool that retrieves ticket information.

The agent can retrieve details such as:

- Ticket status
- Ticket priority
- Assigned employee information

This demonstrates how an LLM can interact with application functionality instead of relying only on its own generated responses.

## Tech Stack

- PHP
- Laravel
- Large Language Models (LLM)
- Function Calling
- Laravel Cache
- Markdown Instructions

## Getting Started

### Requirements

- PHP
- Composer
- Laravel-compatible environment

### Installation

1. Clone the repository:

```bash
git clone <repository-url>
```

2. Navigate to the project directory:

```bash
cd <project-folder>
```

3. Install dependencies:

```bash
composer install
```

4. Create your environment file:

```bash
cp .env.example .env
```

5. Generate the application key:

```bash
php artisan key:generate
```

6. Configure the required LLM credentials and application settings in your environment file.

7. Start the development server:

```bash
php artisan serve
```

## Current Limitations

This is an educational project focused on understanding AI Agent architecture.

- Uses static sample data.
- No real database integration yet.
- Authorization is not implemented yet.
- Automated tests are still planned.

## Future Improvements

- Integrate a real database.
- Implement proper authentication and authorization.
- Add automated tests.
- Expand the available tools and skills.
- Improve error handling and agent execution.

## Learning Takeaway

Building an AI Agent is not just about sending prompts to an LLM. It is about designing a structured backend workflow that allows the model to interact with tools, process results, and handle multi-step tasks.

This project is a starting point for exploring the intersection of backend development and AI-powered systems.

## License

This project is open-sourced under the MIT License.