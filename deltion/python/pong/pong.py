
import turtle
import time
import math

# Screen setup
win = turtle.Screen()
win.title("Pong by tobitaes")
win.bgcolor("black")
win.setup(width=800, height=600)
win.tracer(0)


# Create paddles
def make_paddle(x):
    p = turtle.Turtle()
    p.speed(0)
    p.shape("square")
    p.color("white")
    p.shapesize(stretch_wid=5, stretch_len=1)
    p.penup()
    p.goto(x, 0)
    return p


left = make_paddle(-350)
right = make_paddle(350)


# Create ball
ball = turtle.Turtle()
ball.speed(0)
ball.shape("square")
ball.color("white")
ball.penup()

ball.dx = 2
ball.dy = -2


# Score
score_left = 0
score_right = 0

pen = turtle.Turtle()
pen.hideturtle()
pen.penup()
pen.color("white")
pen.goto(0, 260)


def draw_score():
    pen.clear()
    pen.write(
        f"{score_left} {score_right}",
        align="center",
        font=("Courier", 32, "bold")
    )


draw_score()


# Paddle controls
def move(paddle, dy):
    y = paddle.ycor() + dy
    if -250 < y < 250:
        paddle.sety(y)


win.listen()
win.onkeypress(lambda: move(left, 40), "w")
win.onkeypress(lambda: move(left, -40), "s")
win.onkeypress(lambda: move(right, 40), "Up")
win.onkeypress(lambda: move(right, -40), "Down")


# Bounce calculation
def bounce(paddle):

    # Calculate where the ball hits the paddle
    hit_position = (ball.ycor() - paddle.ycor()) / 50

    # Limit hit position
    hit_position = max(-1, min(1, hit_position))

    # Calculate current speed
    speed = math.sqrt(ball.dx**2 + ball.dy**2)

    # Calculate new angle
    max_angle = math.radians(50)
    angle = hit_position * max_angle

    # Include part of the old angle
    old_angle = math.atan2(ball.dy, abs(ball.dx))
    angle = angle * 0.8 + old_angle * 0.2

    # Calculate new velocity
    ball.dx = -math.copysign(speed * math.cos(angle), ball.dx)
    ball.dy = speed * math.sin(angle)

    # Increase speed by 10%
    if speed < 7:
        ball.dx *= 1.1
        ball.dy *= 1.1
        print( ball.dx, ball.dy,speed)
    else:   
        ball.dx *= 1.05
        ball.dy *= 1.05
        print( ball.dx, ball.dy,speed)
    if speed < 4:
        color = "white"
    elif speed < 6:
        color = "yellow"
    elif speed < 8.5:
        color = "orange"
    elif speed < 9.5:
        color = "red"
    else:
        color = "purple"
        
    ball.color(color)


# Game timing
last_time = time.perf_counter()


# Game loop
def game_loop():
    global score_left, score_right, last_time

    current_time = time.perf_counter()
    delta_time = min(current_time - last_time, 0.05)
    last_time = current_time

    # Move ball based on elapsed time
    ball.setx(ball.xcor() + ball.dx * delta_time * 60)
    ball.sety(ball.ycor() + ball.dy * delta_time * 60)

    # Top and bottom collision
    if ball.ycor() > 280:
        ball.sety(280)
        ball.dy *= -1

    elif ball.ycor() < -280:
        ball.sety(-280)
        ball.dy *= -1

    # Right score
    if ball.xcor() > 390:
        score_left += 1
        draw_score()
        ball.goto(0, 0)
        ball.dx = -2
        ball.dy = -2
        ball.color("white")

    # Left score
    elif ball.xcor() < -390:
        score_right += 1
        draw_score()
        ball.goto(0, 0)
        ball.dx = 2
        ball.dy = -2
        ball.color("white")

    # Right paddle collision
    if (ball.dx > 0 and
        330 < ball.xcor() < 350 and
        abs(ball.ycor() - right.ycor()) < 55):

        ball.setx(330)
        bounce(right)

    # Left paddle collision
    if (ball.dx < 0 and
        -350 < ball.xcor() < -330 and
        abs(ball.ycor() - left.ycor()) < 55):

        ball.setx(-330)
        bounce(left)

    # Update screen
    
    win.update()
    win.ontimer(game_loop, 16)
    

# Start game
game_loop()
win.mainloop()