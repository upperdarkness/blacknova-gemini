# BlackNova Traders

A modern reimplementation of the classic BlackNova Traders space trading game in PHP 8.2+ with PostgreSQL.

## Features

- **Space Trading**: Buy and sell commodities at ports across the galaxy
- **Ship Combat**: Engage other players in tactical space battles
- **Ship Upgrades**: Improve engines, weapons, shields, and cargo capacity
- **Exploration**: Navigate through 100+ interconnected sectors
- **Rankings**: Compete for the top position on the leaderboard

## Technology Stack

- **Backend**: Pure PHP 8.2+ (no framework dependencies)
- **Database**: PostgreSQL 12+
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Architecture**: MVC pattern with service layer

## Installation

### Prerequisites

- PHP 8.2 or higher
- PostgreSQL 12 or higher
- Composer (for autoloading)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd blacknova-gemini
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   ```

   Edit `.env` and set your database credentials:
   ```
   DB_HOST=localhost
   DB_PORT=5432
   DB_NAME=blacknova
   DB_USER=your_username
   DB_PASS=your_password
   ```

4. **Create database**
   ```bash
   psql -U postgres -c "CREATE DATABASE blacknova;"
   psql -U postgres -c "CREATE USER blacknova WITH PASSWORD 'your_password';"
   psql -U postgres -c "GRANT ALL PRIVILEGES ON DATABASE blacknova TO blacknova;"
   ```

5. **Run setup script**
   ```bash
   php bin/setup.php
   ```

6. **Start the development server**
   ```bash
   php -S localhost:8000 -t public
   ```

7. **Access the game**

   Open your browser to: `http://localhost:8000`

## Game Tick (Optional)

For turn/energy regeneration and port restocking, set up a cron job:

```bash
*/10 * * * * cd /path/to/blacknova-gemini && php bin/game-tick.php >> logs/game-tick.log 2>&1
```

## Project Structure

```
blacknova-gemini/
├── bin/                    # Command-line scripts
│   ├── setup.php          # Database setup
│   └── game-tick.php      # Periodic game tasks
├── database/              # Database files
│   ├── schema.sql         # PostgreSQL schema
│   └── seed.sql           # Initial data
├── public/                # Web root
│   └── index.php          # Entry point
├── src/                   # Application code
│   ├── Core/              # Core framework
│   │   ├── Application.php
│   │   ├── Config.php
│   │   ├── Database.php
│   │   ├── Request.php
│   │   ├── Response.php
│   │   └── Router.php
│   ├── Controllers/       # HTTP controllers
│   │   ├── AuthController.php
│   │   ├── GameController.php
│   │   └── HomeController.php
│   ├── Models/            # Data models
│   │   ├── Ship.php
│   │   ├── Sector.php
│   │   └── Port.php
│   └── Services/          # Business logic
│       ├── AuthService.php
│       ├── MovementService.php
│       ├── TradingService.php
│       ├── CombatService.php
│       └── GameService.php
├── views/                 # HTML templates
│   ├── auth/
│   ├── game/
│   └── layout.php
├── routes/                # Route definitions
│   └── web.php
├── .env.example           # Environment template
├── composer.json          # Dependencies
└── README.md
```

## Gameplay

### Getting Started

1. Register a new account
2. You'll start with a basic ship in a safe sector
3. Initial resources: 1000 credits, 1000 turns, 1000 energy

### Trading

- Navigate to sectors with ports
- Buy commodities when they're cheap
- Sell them at other ports for profit
- Different port types specialize in different commodities

### Combat

- Attack other players in the same sector
- Deal damage based on your weapon level
- Shields reduce incoming damage
- Destroying a ship steals 50% of their credits

### Ship Upgrades

- **Engines**: Better movement capabilities
- **Weapons**: Higher combat damage
- **Shields**: Reduce damage taken
- **Cargo Holds**: Carry more commodities

### Strategy Tips

- Trade between specialized ports for maximum profit
- Upgrade your ship before engaging in combat
- Keep an eye on your turns and energy
- Avoid war zones until you're strong enough

## API Endpoints

### Authentication
- `GET /login` - Login page
- `POST /login` - Authenticate user
- `GET /register` - Registration page
- `POST /register` - Create new account
- `GET /logout` - Logout

### Game
- `GET /game` - Main game interface
- `POST /game/move` - Move to another sector
- `POST /game/trade` - Buy/sell commodities
- `POST /game/attack` - Attack another ship
- `POST /game/upgrade` - Upgrade ship component
- `GET /game/rankings` - View player rankings
- `GET /game/stats` - Game statistics

## Database Schema

### Core Tables

- **users**: Player accounts
- **ships**: Player ships and stats
- **sectors**: Game map nodes
- **sector_links**: Movement graph
- **ports**: Trading stations
- **planets**: Player-owned bases (future feature)
- **combat_logs**: Combat history
- **game_events**: Event logging

## Security

- Passwords hashed with bcrypt
- SQL injection prevention via prepared statements
- Session-based authentication
- Input validation on all user inputs

## Performance

- PostgreSQL indexes on frequently queried columns
- Efficient JSON storage for flexible data
- Minimal dependencies for fast loading
- Optimized queries with proper JOINs

## Contributing

This is a minimal implementation. Potential enhancements:

- Planet colonization system
- Team/alliance functionality
- More ship types and equipment
- Quest/mission system
- Real-time notifications
- WebSocket support for live updates

## License

Open source - feel free to modify and extend!

## Credits

Based on the original BlackNova Traders game concept.
