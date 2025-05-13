# Dependency Graph

A PHP library for generating and analyzing dependency graphs in your project. This tool helps developers visualize and understand the complex relationships between different components of a PHP application.

## Features

- 📊 Generate comprehensive dependency graphs
- 🔍 Analyze inter-class and inter-module dependencies
- 🌈 Support for multiple output formats
- 🚀 Easy integration into existing PHP projects

## Installation

Install the library using Composer by running the following command in your project directory:

```bash
composer global require jdecool/dependency-graph
```

## Usage

To generate a dependency graph for your project, use the command-line interface:

```bash
vendor/bin/dependency-graph generate /path/to/your/project
```

### Available Options

* `--output`: Specify the output format (default: text)
* `--format`: Choose between different graph visualization formats
* `--exclude`: Exclude specific directories or files from analysis

## Requirements

* PHP 8.4 or higher
* Composer

## Contributing

Contributions are welcome! 🤝

1. Fork the repository
2. Create your feature branch (git checkout -b feature/AmazingFeature)
3. Commit your changes (git commit -m 'Add some AmazingFeature')
4. Push to the branch (git push origin feature/AmazingFeature)
5. Open a Pull Request

## License

MIT

# Contact

If you have any questions or suggestions, please open an issue on the GitHub repository.
