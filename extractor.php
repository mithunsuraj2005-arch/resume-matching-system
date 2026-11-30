<?php

function cleanText($text)
{
    $text = preg_replace('/\s+/', ' ', $text);

    return trim($text);
}


/*
|--------------------------------------------------------------------------
| Extract Email
|--------------------------------------------------------------------------
*/

function extractEmail($text)
{
    preg_match(
        '/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/',
        $text,
        $matches
    );

    return $matches[0] ?? "";
}


/*
|--------------------------------------------------------------------------
| Extract Phone
|--------------------------------------------------------------------------
*/

function extractPhone($text)
{
    preg_match(
        '/(?:\+91[\s-]?)?[6-9]\d{9}/',
        $text,
        $matches
    );

    return $matches[0] ?? "";
}


/*
|--------------------------------------------------------------------------
| Extract Skills
|--------------------------------------------------------------------------
*/

function extractSkills($text)
{
    $skillsList = [

        "PHP",
        "MySQL",
        "JavaScript",
        "HTML",
        "CSS",
        "Python",
        "Java",
        "C",
        "C++",
        "React",
        "Angular",
        "Node.js",
        "Laravel",
        "CodeIgniter",
        "REST API",
        "API",
        "Git",
        "GitHub",
        "Bootstrap",
        "jQuery",
        "SQL",
        "MongoDB",
        "PostgreSQL",
        "AWS",
        "Docker",
        "Figma",
        "WordPress"
    ];

    $foundSkills = [];

    foreach ($skillsList as $skill) {

        if (
            preg_match(
                '/\b' . preg_quote($skill, '/') . '\b/i',
                $text
            )
        ) {

            $foundSkills[] = $skill;
        }
    }

    return array_values(array_unique($foundSkills));
}


/*
|--------------------------------------------------------------------------
| Extract Experience
|--------------------------------------------------------------------------
*/

function extractExperience($text)
{
    preg_match_all(
        '/(\d+(?:\.\d+)?)\s*\+?\s*(?:years?|yrs?)/i',
        $text,
        $matches
    );

    if (empty($matches[1])) {
        return 0;
    }

    $highest = 0;

    foreach ($matches[1] as $value) {

        if ((float)$value > $highest) {
            $highest = (float)$value;
        }
    }

    return $highest;
}


/*
|--------------------------------------------------------------------------
| Extract Name
|--------------------------------------------------------------------------
*/

function extractName($text)
{
    $lines = preg_split('/\r\n|\r|\n/', $text);

    foreach ($lines as $line) {

        $line = trim($line);

        if ($line === "") {
            continue;
        }

        if (
            preg_match('/@/', $line) ||
            preg_match('/\d{10}/', $line) ||
            stripos($line, "resume") !== false ||
            stripos($line, "curriculum") !== false
        ) {
            continue;
        }

        if (
            preg_match(
                '/^[A-Za-z]+(?:\s+[A-Za-z]+){1,3}$/',
                $line
            )
        ) {

            return $line;
        }
    }

    return "Unknown";
}


/*
|--------------------------------------------------------------------------
| Extract Education
|--------------------------------------------------------------------------
*/

function extractEducation($text)
{
    $educationKeywords = [
        "B.E",
        "BE",
        "B.Tech",
        "BTech",
        "M.E",
        "ME",
        "M.Tech",
        "MTech",
        "B.Sc",
        "BSc",
        "M.Sc",
        "MSc",
        "MBA",
        "MCA",
        "BCA",
        "Bachelor",
        "Master",
        "Computer Science",
        "Information Technology"
    ];

    $found = [];

    foreach ($educationKeywords as $education) {

        if (
            preg_match(
                '/\b' . preg_quote($education, '/') . '\b/i',
                $text
            )
        ) {

            $found[] = $education;
        }
    }

    return implode(", ", array_unique($found));
}