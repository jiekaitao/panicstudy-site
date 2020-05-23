import sys
# I know, python lists are zero indexed, but the sys module uses index [0] for the calling file. 
who = sys.argv[1]
test = sys.argv[2]

print(f"Hello {who} {test}")