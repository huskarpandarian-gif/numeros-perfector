<?php
limite = 5

print("Números perfectos:")

for numero in range(2, limite + 1):
    suma = 0

    for divisor in range(1, numero):
        if numero % divisor == 0:
            suma += divisor

    if suma == numero:
        print(numero)
