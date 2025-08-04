this project is about connecting openai gpt 3.5 turbo api to a laravel blog generator. you type a title, it goes to openai, and you get a blog post back.

I will submit the video as it is because i lost 2 hours trying to push the repo to github because of the file size even with lfs it wasnt working somehow so im just going to upload it directly

learning goals

 you learn to connect laravel to an outside api safely, build a service class so the controller is clean, write good prompts, and show the ai text in a blade form.

real world use

 this is the same setup a lot of apps use to make ai generated content.

what the app does

 you type a blog title, it sends it to openai, gets text back, and shows it on the form so you can edit it.

requirements checklist

* make a laravel form where you can type a blog title

* the form should send what you type to a controller when you click submit

* the controller checks the input and sends it to a service class

* the service class is the one that calls the openai api using http post

* your api key should be hidden in the .env file not hard coded

* when openai sends back the text it should show in the same form so you can edit

* if the api fails, the error should be caught and written in the logs

* you have to push the finished project to github and write a readme

Setup

 clone the repo, cd into it, and make sure laravel runs. add your openai key to the env file:

 OPENAI\_API\_KEY=your\_openai\_key\_here  
 OPENAI\_API\_URL=[https://api.openai.com/v1](https://api.openai.com/v1)  
 OPENAI\_MODEL=gpt-3.5-turbo

run the app  
 run php artisan serve and open [http://localhost:8000/ai-form](http://localhost:8000/ai-form) in the browser. type a title and click generate.

github stuff  
 make a repo, commit the code, push it up. screenshots are optional but make it look nice.

reflection (what to write in the readme answers)

* how the ai’s text changed when you changed the tone or role in your prompt (example: friendly vs formal blogger)

* what you would improve if this was a real production app (example: add caching, better error handling)

* one thing you learned in laravel that you didn’t know before (example: using service classes or http client)

