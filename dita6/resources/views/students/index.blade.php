<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menaxhimi i Studentëve</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        h1 {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        
        input, textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
        }
        
        .students-list {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.8em;
        }
        
        .student-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 5px solid #667eea;
            transition: transform 0.2s;
        }
        
        .student-card:hover {
            transform: translateX(5px);
        }
        
        .student-name {
            font-size: 1.3em;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .student-email {
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .student-message {
            color: #666;
            line-height: 1.6;
        }
        
        .no-students {
            text-align: center;
            color: #999;
            padding: 40px;
            font-size: 1.1em;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 5px solid #28a745;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 5px solid #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Menaxhimi i Studentëve</h1>
        
        <div class="form-container">
            <h2>Shto Student të Ri</h2>
            
            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif
            
            {{-- Gabimet e validimit --}}
            @if($errors->any())
                <div class="error-message">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="/store" method="POST">
                {{-- @csrf është një directive e Laravel Blade që përdoret për siguri në forma (forms). --}}
                @csrf
                <div class="form-group">
                    <label for="name">Emri dhe Mbiemri</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Shkruaj emrin...">
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="Shkruaj email-in...">
                </div>
                
                <div class="form-group">
                    <label for="message">Mesazhi</label>
                    <textarea id="message" name="message" required placeholder="Shkruaj mesazhin...">{{ old('message') }}</textarea>
                </div>
                
                <button type="submit">Shto Student</button>
            </form>
        </div>
        
        <div class="students-list">
            <h2>Lista e Studentëve ({{ $students->count() }})</h2>
            
            @if($students->count() > 0)
                @foreach($students as $student)
                    <div class="student-card">
                        <div class="student-name">{{ $student->name }}</div>
                        <div class="student-email">✉️ {{ $student->email }}</div>
                        <div class="student-message">{{ $student->message }}</div>
                    </div>
                @endforeach
            @else
                <div class="no-students">
                    Nuk ka studentë ende. Shto të parin!
                </div>
            @endif
        </div>
    </div>
</body>
</html>
