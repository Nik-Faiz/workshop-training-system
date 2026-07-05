<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use ReflectionClass;
use ReflectionMethod;

class GenerateControllerDocumentation extends Command
{
    protected $signature = 'docs:controllers';
    protected $description = 'Generate controller documentation';

    public function handle()
    {
        $controllers = collect(File::allFiles(app_path('Http/Controllers')));

        $doc = "# Controllers Documentation\n\n";
        $doc .= "Generated on: " . now()->toDateTimeString() . "\n\n";
        $doc .= "## Workshop & Training System - Controllers\n\n";

        foreach ($controllers as $file) {
            // Skip abstract classes and traits
            $filename = $file->getRelativePathname();
            if (str_contains($filename, 'Controller') === false) {
                continue;
            }

            $className = 'App\\Http\\Controllers\\' . str_replace(
                ['/', '.php'],
                ['\\', ''],
                $filename
            );

            if (!class_exists($className)) {
                continue;
            }

            $doc .= $this->documentController($className);
        }

        File::ensureDirectoryExists(base_path('docs'));
        File::put(base_path('docs/controllers.md'), $doc);

        $this->info('✅ Controllers docs generated at docs/controllers.md');
        $this->info('📁 View the file: ' . base_path('docs/controllers.md'));
    }

    private function documentController(string $className): string
    {
        $reflection = new ReflectionClass($className);
        $output = "## " . $reflection->getShortName() . "\n\n";
        $output .= "**Full Class:** `{$className}`\n\n";
        $output .= "**Location:** `" . $reflection->getFileName() . "`\n\n";

        // Get methods
        $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
        $output .= "### Methods\n\n";
        $output .= "| Method | Parameters | Description |\n";
        $output .= "|--------|------------|-------------|\n";

        foreach ($methods as $method) {
            if ($method->class === $className) {
                $params = [];
                foreach ($method->getParameters() as $param) {
                    $params[] = '$' . $param->getName();
                }
                $paramStr = implode(', ', $params);

                $description = $this->getControllerDescription($reflection->getShortName(), $method->getName());
                $output .= "| `{$method->getName()}` | {$paramStr} | {$description} |\n";
            }
        }

        $output .= "\n---\n\n";
        return $output;
    }

    private function getControllerDescription($controller, $method)
    {
        $descriptions = [
            'DashboardController' => [
                'index' => 'Display dashboard with statistics.',
            ],
            'WorkshopController' => [
                'index' => 'Display all workshops with search and filter.',
                'create' => 'Show form to create a new workshop.',
                'store' => 'Store a new workshop in the database.',
                'show' => 'Display a specific workshop.',
                'edit' => 'Show form to edit a workshop.',
                'update' => 'Update a workshop in the database.',
                'destroy' => 'Delete a workshop from the database.',
            ],
            'ParticipantController' => [
                'index' => 'Display all participants with search.',
                'create' => 'Show form to create a new participant.',
                'store' => 'Store a new participant in the database.',
                'show' => 'Display a specific participant.',
                'edit' => 'Show form to edit a participant.',
                'update' => 'Update a participant in the database.',
                'destroy' => 'Delete a participant from the database.',
            ],
            'RegistrationController' => [
                'index' => 'Display all registrations with filter.',
                'create' => 'Show form to create a new registration.',
                'store' => 'Store a new registration in the database.',
                'show' => 'Display a specific registration.',
                'edit' => 'Show form to edit a registration.',
                'update' => 'Update a registration in the database.',
                'destroy' => 'Delete a registration from the database.',
            ],
        ];

        return $descriptions[$controller][$method] ?? 'Handle ' . $method . ' operation.';
    }
}