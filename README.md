# Split Bill App

A modern, user-friendly Laravel application for splitting bills and expenses among friends. Built with Bootstrap 5 and Font Awesome for a sleek, responsive design.

## Features

- 📱 **Responsive Design** - Works perfectly on mobile, tablet, and desktop
- 👥 **Friend Management** - Add friends to your bills easily
- 💰 **Expense Tracking** - Add items with costs and split them among friends
- 🧮 **Automatic Calculations** - Smart bill splitting with automatic calculations
- 🎨 **Modern UI** - Clean, gradient-based design with intuitive navigation
- 🚀 **No Registration Required** - Start splitting bills immediately

## How It Works

1. **Create a Bill** - Start by creating a new bill with a name
2. **Add Friends** - Include all friends who will share the expenses
3. **Add Items** - Enter each expense item and select who should pay for it
4. **Get Results** - See exactly who owes what to whom

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/split-bill-app.git
   cd split-bill-app
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Set up environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Set up database**
   ```bash
   php artisan migrate
   ```

5. **Start the development server**
   ```bash
   php artisan serve
   ```

6. **Visit the application**
   - Open your browser and go to `http://localhost:8000`

## Usage

### Creating a New Bill
1. Click on "Create New Bill" from the homepage
2. Enter a descriptive name for your bill
3. Click "Create Bill" to proceed

### Managing Your Bill
1. **Add Friends**: Enter friend names one by one to include them in the bill
2. **Add Expenses**: 
   - Enter item name and cost
   - Select which friends should share this expense
   - Click "Add Item" to save
3. **View Results**: The app automatically calculates who owes what to whom

### Example Scenarios
- **Restaurant bills** - Split meals among friends
- **Group trips** - Share accommodation, transport, and activity costs
- **Household expenses** - Divide rent, utilities, and groceries
- **Event planning** - Split party supplies and venue costs

## Technology Stack

- **Backend**: Laravel PHP Framework
- **Frontend**: Blade Templates with Bootstrap 5.3
- **Database**: SQLite (easily switchable to MySQL/PostgreSQL)
- **Icons**: Font Awesome 6.4.0
- **Styling**: Custom CSS with gradient designs

## Models & Relationships

- **Bill**: Main container for expenses
- **Friend**: Users participating in bill splitting  
- **Item**: Individual expenses to be split
- **ItemShare**: Junction table linking items to friends

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
