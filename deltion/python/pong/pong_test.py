import turtle
win = turtle.Screen()
win.title("Pong by tobitaes")
win.bgcolor("black")
win.setup(width=800, height=600)
border = turtle.Turtle()
border.speed(0)
border.color("white")
border.penup()
border.goto(-390, 290)
border.pendown()

for _ in range(2):
    border.forward(780)
    border.right(90)
    border.forward(580)
    border.right(90)

border.hideturtle()
#win.tracer(0)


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

speed = 1
ball = turtle.Turtle()
ball.speed(speed)
ball.shape("square")
ball.color("white")
ball.penup()
ball.dx = 8
ball.dy = -8

score_left = 0
score_right = 0

pen = turtle.Turtle()
pen.hideturtle()
pen.penup()
pen.color("white")
pen.goto(0, 260)

def draw_score():
    pen.clear()
    pen.write(f"{score_left} {score_right}",
               align="center", font=("Courier", 32, "bold"))

draw_score()

def move(paddle, dy):
   y = paddle.ycor() + dy
   if -250 < y < 250:
       paddle.sety(y)

win.listen()
win.onkeypress(lambda: move(left, 30), "w")
win.onkeypress(lambda: move(left, -30), "s")
win.onkeypress(lambda: move(right, 30), "Up")
win.onkeypress(lambda: move(right, -30), "Down")

def game_loop():
    global score_left, score_right, speed

    ball.setx(ball.xcor() + ball.dx)
    ball.sety(ball.ycor() + ball.dy)

    if ball.ycor() > 580 or ball.ycor() < -280:
        ball.dy *= -1

    if ball.xcor() > 380:
        score_left += 1
        draw_score()
        ball.goto(0, 0)
        ball.dx *= -1

    if ball.xcor() < -390:
            score_right += 1
            draw_score()
            ball.goto(0, 0)
            ball.dx *= -1

    if (ball.dx>0 and 330 < ball.xcor()< 350
        and abs(ball.ycor() - right.ycor()) < 55):
        ball.dx *= -1
        ball.dx *= 1.1
        ball.dy *= 1.1
        print("hit right paddle")

    if (ball.dx < 0 and
        -350 < ball.xcor() < -330 and
        abs(ball.ycor() - left.ycor()) < 55):
        ball.dx *= -1
        ball.dx *= 1.1
        ball.dy *= 1.1
        print("hit left paddle")

    win.update()
    win.ontimer(game_loop, 64)

game_loop()
win.mainloop()