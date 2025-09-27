# Brief Korrekturen - Correction Examples

This folder contains example corrections that help fine-tune the AI's evaluation and grading system.

## How it Works

The AI system automatically reads all `.txt` files from this folder and uses them as reference examples to:
- Maintain consistent grading standards
- Provide more accurate feedback
- Learn from good correction practices
- Improve criticism and evaluation quality

## File Format

Each correction example should follow this structure:

```
BRIEF KORREKTUR BEISPIEL X
============================

ORIGINAL STUDENT TEXT:
[The student's original text with errors]

TEMPLATE BRIEF:
[The template letter type]

KORREKTUR:
[The corrected version of the student's text]

BEWERTUNG:
Inhalt: X/10 - [Brief explanation]
Stil: Y/10 - [Brief explanation]
Grammatik: Z/10 - [Brief explanation]
Wortschatz: A/10 - [Brief explanation]
Gesamtnote: B/40 - [PASSED/FAILED]

SPEZIFISCHE FEHLER:
- "incorrect text" → "corrected text" (explanation)
- [List other specific errors]

KRITIK UND VERBESSERUNGSVORSCHLÄGE:
[Detailed feedback and suggestions for improvement]
```

## Adding New Examples

1. Create a new `.txt` file in this folder
2. Follow the format above
3. Include realistic B1-level errors and appropriate corrections
4. Provide detailed grading explanations
5. The system will automatically pick up the new example

## Benefits

- **Consistent Grading**: AI learns from your grading standards
- **Better Feedback**: More precise and helpful criticism
- **Quality Control**: Ensures evaluations match your expectations
- **Continuous Improvement**: Add more examples to refine the system

## Tips for Good Examples

- Include various types of errors (grammar, vocabulary, style, content)
- Show different difficulty levels and scoring scenarios
- Provide clear explanations for each grade
- Include both positive and negative examples
- Cover different letter types and situations
